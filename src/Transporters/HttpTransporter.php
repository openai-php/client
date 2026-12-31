<?php

declare(strict_types=1);

namespace OpenAI\Transporters;

use Closure;
use GuzzleHttp\Exception\BadResponseException;
use JsonException;
use OpenAI\Contracts\TransporterContract;
use OpenAI\Enums\Transporter\ContentType;
use OpenAI\Exceptions\ErrorException;
use OpenAI\Exceptions\RateLimitException;
use OpenAI\Exceptions\ServerException;
use OpenAI\Exceptions\TransporterException;
use OpenAI\Exceptions\UnserializableResponse;
use OpenAI\ValueObjects\Transporter\AdaptableResponse;
use OpenAI\ValueObjects\Transporter\BaseUri;
use OpenAI\ValueObjects\Transporter\Headers;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\QueryParams;
use OpenAI\ValueObjects\Transporter\Response;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use RuntimeException;

/**
 * @internal
 */
final class HttpTransporter implements TransporterContract
{
    /**
     * Creates a new Http Transporter instance.
     *
     * @param  Closure(RequestInterface): ResponseInterface  $streamHandler
     */
    public function __construct(
        private readonly ClientInterface $client,
        private readonly BaseUri $baseUri,
        private Headers $headers,
        private readonly QueryParams $queryParams,
        private readonly Closure $streamHandler,
    ) {
        // ..
    }

    /**
     * {@inheritDoc}
     */
    public function addHeader(string $name, string $value): self
    {
        $this->headers = $this->headers->withCustomHeader($name, $value);

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function requestObject(Payload $payload): Response
    {
        $request = $payload->toRequest($this->baseUri, $this->headers, $this->queryParams);

        $response = $this->sendRequest(fn (): ResponseInterface => $this->client->sendRequest($request));

        $this->throwIfError($response);
        $contents = $this->readResponseBody($response);

        try {
            /** @var array{error?: array{message: string, type: string, code: string}} $data */
            $data = json_decode($contents, associative: true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException $jsonException) {
            throw new UnserializableResponse($jsonException, $response);
        }

        return Response::from($data, $response->getHeaders());
    }

    /**
     * {@inheritDoc}
     */
    public function requestStringOrObject(Payload $payload): AdaptableResponse
    {
        $request = $payload->toRequest($this->baseUri, $this->headers, $this->queryParams);

        $response = $this->sendRequest(fn (): ResponseInterface => $this->client->sendRequest($request));

        $this->throwIfError($response);
        $contents = $this->readResponseBody($response);

        if (str_contains($response->getHeaderLine('Content-Type'), ContentType::TEXT_PLAIN->value)) {
            $this->throwIfUnsuccessful($response);

            return AdaptableResponse::from($contents, $response->getHeaders());
        }

        try {
            /** @var array{error?: array{message: string, type: string, code: string}} $data */
            $data = json_decode($contents, associative: true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException $jsonException) {
            throw new UnserializableResponse($jsonException, $response);
        }

        return AdaptableResponse::from($data, $response->getHeaders());
    }

    /**
     * {@inheritDoc}
     */
    public function requestContent(Payload $payload, bool $requireSuccess = false): string
    {
        $request = $payload->toRequest($this->baseUri, $this->headers, $this->queryParams);

        $response = $this->sendRequest(fn (): ResponseInterface => $this->client->sendRequest($request));

        $this->throwIfError($response);
        $contents = $this->readResponseBody($response);

        if ($requireSuccess) {
            $this->throwIfUnsuccessful($response);
        }

        return $contents;
    }

    /**
     * {@inheritDoc}
     */
    public function requestStream(Payload $payload): ResponseInterface
    {
        $request = $payload->toRequest($this->baseUri, $this->headers, $this->queryParams);

        $response = $this->sendRequest(fn (): ResponseInterface => ($this->streamHandler)($request));

        $this->throwIfError($response);

        return $response;
    }

    /**
     * @param  Closure(): ResponseInterface  $callable
     */
    private function sendRequest(Closure $callable): ResponseInterface
    {
        try {
            return $callable();
        } catch (ClientExceptionInterface $clientException) {
            if ($clientException instanceof BadResponseException) {
                $this->throwIfError($clientException->getResponse());
            }

            throw new TransporterException($clientException);
        }
    }

    private function readResponseBody(ResponseInterface $response): string
    {
        try {
            $body = $response->getBody();

            if ($body->isSeekable()) {
                $body->rewind();
            }

            return $body->getContents();
        } catch (RuntimeException $exception) {
            if ($response->getStatusCode() >= 400) {
                throw new ErrorException("Unable to read response body (HTTP {$response->getStatusCode()}).", $response, $exception);
            }

            throw new TransporterException($exception);
        }
    }

    private function throwIfUnsuccessful(ResponseInterface $response, mixed $data = null): void
    {
        $statusCode = $response->getStatusCode();

        if ($statusCode >= 200 && $statusCode < 300) {
            return;
        }

        // OpenAI-compatible servers and gateways also send errors like {"detail": "Not Found"} or {"message": "Forbidden", "code": 403}.
        $data = is_array($data) ? $data : [];
        $message = $data['message'] ?? $data['detail'] ?? null;
        $error = ['message' => is_string($message) ? $message : "Unexpected HTTP status {$statusCode}."];

        if (is_string($data['type'] ?? null)) {
            $error['type'] = $data['type'];
        }

        if (is_string($data['code'] ?? null) || is_int($data['code'] ?? null)) {
            $error['code'] = $data['code'];
        }

        throw new ErrorException($error, $response);
    }

    /**
     * Throws for every error status, except when the body of a client error is not JSON: the caller decides about that.
     */
    private function throwIfError(ResponseInterface $response): void
    {
        $statusCode = $response->getStatusCode();

        if ($statusCode < 400) {
            return;
        }

        if ($statusCode === 429) {
            throw new RateLimitException($response);
        }

        if ($statusCode >= 500) {
            throw new ServerException($response);
        }

        $contents = $this->readResponseBody($response);

        try {
            /** @var array{error?: string|array{message?: string|array<int, string>, type?: ?string, status?: string|int|null, code?: string|int|null}}|array<int, array{error?: string|array{message?: string|array<int, string>, type?: ?string, status?: string|int|null, code?: string|int|null}}> $data */
            $data = json_decode($contents, associative: true, flags: JSON_THROW_ON_ERROR);

            $error = $data['error'] ?? $data[0]['error'] ?? null;

            if (is_string($error) || is_array($error)) {
                throw new ErrorException($error, $response);
            }

            $this->throwIfUnsuccessful($response, $data);
        } catch (JsonException $jsonException) {
            // Due to some JSON coming back from OpenAI as text/plain, we need to avoid an early return from purely content-type checks.
            if (! str_contains($response->getHeaderLine('Content-Type'), ContentType::JSON->value)) {
                return;
            }

            throw new UnserializableResponse($jsonException, $response);
        }
    }
}
