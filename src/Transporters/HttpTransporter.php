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

        $this->throwIfRateLimit($response);
        $this->throwIfServerError($response);
        $contents = $this->readResponseBody($response);
        $this->throwIfJsonError($response, $contents);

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

        $this->throwIfRateLimit($response);
        $this->throwIfServerError($response);
        $contents = $this->readResponseBody($response);
        $this->throwIfJsonError($response, $contents);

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

        $this->throwIfRateLimit($response);
        $this->throwIfServerError($response);
        $contents = $this->readResponseBody($response);
        $this->throwIfJsonError($response, $contents);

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

        $this->throwIfRateLimit($response);
        $this->throwIfServerError($response);
        $this->throwIfJsonError($response, $response);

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
                $this->throwIfRateLimit($clientException->getResponse());
                $this->throwIfServerError($clientException->getResponse());
                $this->throwIfJsonError($clientException->getResponse(), $clientException->getResponse());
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

    private function throwIfRateLimit(ResponseInterface $response): void
    {
        if ($response->getStatusCode() !== 429) {
            return;
        }

        throw new RateLimitException($response);
    }

    private function throwIfServerError(ResponseInterface $response): void
    {
        if ($response->getStatusCode() < 500) {
            return;
        }

        throw new ServerException($response);
    }

    private function throwIfUnsuccessful(ResponseInterface $response, mixed $data = null): void
    {
        $statusCode = $response->getStatusCode();

        if ($statusCode >= 200 && $statusCode < 300) {
            return;
        }

        // OpenAI-compatible servers and gateways also send errors like {"detail": "Not Found"} or {"message": "Forbidden"}.
        $message = is_array($data) ? $data['message'] ?? $data['detail'] ?? null : null;

        throw new ErrorException(is_string($message) ? $message : "Unexpected HTTP status {$statusCode}.", $response);
    }

    private function throwIfJsonError(ResponseInterface $response, string|ResponseInterface $contents): void
    {
        if ($response->getStatusCode() < 400) {
            return;
        }

        if ($contents instanceof ResponseInterface) {
            $contents = $this->readResponseBody($contents);
        }

        try {
            /** @var array{error?: string|array{message?: string|array<int, string>, type?: ?string, status?: string|int|null, code?: string|int|null}}|array<int, array{error?: string|array{message?: string|array<int, string>, type?: ?string, status?: string|int|null, code?: string|int|null}}> $data */
            $data = json_decode($contents, associative: true, flags: JSON_THROW_ON_ERROR);

            if (isset($data['error'])) {
                throw new ErrorException($data['error'], $response);
            }

            if (isset($data[0]['error'])) {
                throw new ErrorException($data[0]['error'], $response);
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
