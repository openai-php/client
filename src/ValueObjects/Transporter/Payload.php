<?php

declare(strict_types=1);

namespace OpenAI\ValueObjects\Transporter;

use Http\Discovery\Psr17Factory;
use Http\Message\MultipartStream\MultipartStreamBuilder;
use OpenAI\Contracts\Request;
use OpenAI\Enums\Transporter\ContentType;
use OpenAI\Enums\Transporter\Method;
use OpenAI\ValueObjects\File;
use OpenAI\ValueObjects\ResourceUri;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\StreamInterface;
use Psr\Http\Message\UploadedFileInterface;
use SplFileInfo;

/**
 * @internal
 */
final readonly class Payload
{
    /**
     * Creates a new Request value object.
     *
     * @param  array<string, mixed>|null  $parameters
     * @param  array<string, string>  $headers
     */
    private function __construct(
        private ContentType $contentType,
        private Method $method,
        private ResourceUri $uri,
        private ?array $parameters = [],
        private array $headers = [],
    ) {
        // ..
    }

    /**
     * Creates a new Payload value object from the given parameters.
     *
     * @param  array<string, mixed>  $parameters
     */
    public static function list(string $resource, array $parameters = []): self
    {
        $contentType = ContentType::JSON;
        $method = Method::GET;
        $uri = ResourceUri::list($resource);

        return new self($contentType, $method, $uri, $parameters);
    }

    /**
     * Creates a new Payload value object from the given parameters.
     *
     * @param  array<string, mixed>  $parameters
     */
    public static function retrieve(string $resource, string $id, string $suffix = '', array $parameters = []): self
    {
        $contentType = ContentType::JSON;
        $method = Method::GET;
        $uri = ResourceUri::retrieve($resource, $id, $suffix);

        return new self($contentType, $method, $uri, $parameters);
    }

    /**
     * Creates a new Payload value object from the given parameters.
     *
     * @param  array<string, mixed>  $parameters
     */
    public static function modify(string $resource, string $id, array $parameters = []): self
    {
        $contentType = ContentType::JSON;
        $method = Method::POST;
        $uri = ResourceUri::modify($resource, $id);

        return new self($contentType, $method, $uri, $parameters);
    }

    /**
     * Creates a new Payload value object from the given parameters.
     */
    public static function retrieveContent(string $resource, string $id): self
    {
        $contentType = ContentType::JSON;
        $method = Method::GET;
        $uri = ResourceUri::retrieveContent($resource, $id);

        return new self($contentType, $method, $uri);
    }

    /**
     * Creates a new Payload value object from the given parameters.
     *
     * @param  array<string, mixed>|null  $parameters
     */
    public static function create(string $resource, ?array $parameters): self
    {
        $contentType = ContentType::JSON;
        $method = Method::POST;
        $uri = ResourceUri::create($resource);

        return new self($contentType, $method, $uri, $parameters);
    }

    /**
     * Creates a new Payload value object from the given parameters.
     *
     * @param  array<string, mixed>  $parameters
     */
    public static function upload(string $resource, array $parameters): self
    {
        $contentType = ContentType::MULTIPART;
        $method = Method::POST;
        $uri = ResourceUri::upload($resource);

        return new self($contentType, $method, $uri, $parameters);
    }

    /**
     * Creates a new Payload value object from the given parameters.
     */
    public static function cancel(string $resource, string $id): self
    {
        $contentType = ContentType::JSON;
        $method = Method::POST;
        $uri = ResourceUri::cancel($resource, $id);

        return new self($contentType, $method, $uri);
    }

    /**
     * Creates a new Payload value object from the given parameters.
     *
     * @param  array<string, mixed>  $parameters
     */
    public static function delete(string $resource, string $id, array $parameters = []): self
    {
        $contentType = ContentType::JSON;
        $method = Method::DELETE;
        $uri = ResourceUri::delete($resource, $id);

        return new self($contentType, $method, $uri, $parameters);
    }

    /**
     * Returns a copy of the payload that sends the given header with this request only.
     */
    public function withHeader(string $name, string $value): self
    {
        return new self($this->contentType, $this->method, $this->uri, $this->parameters, [...$this->headers, $name => $value]);
    }

    /**
     * Creates a new Psr 7 Request instance.
     */
    public function toRequest(BaseUri $baseUri, Headers $headers, QueryParams $queryParams): RequestInterface
    {
        $psr17Factory = new Psr17Factory;

        $body = null;

        $uri = $baseUri->toString().$this->uri->toString();

        $queryParams = $queryParams->toArray();
        if ($this->method === Method::GET || $this->method === Method::DELETE) {
            $queryParams = [...$queryParams, ...($this->parameters ?? [])];
        }

        if ($queryParams !== []) {
            $uri .= '?'.$this->buildQuery($queryParams);
        }

        foreach ($this->headers as $name => $value) {
            $headers = $headers->withCustomHeader($name, $value);
        }

        $headers = $headers->withContentType($this->contentType);

        if ($this->method === Method::POST && $this->parameters !== null) {
            if ($this->contentType === ContentType::MULTIPART) {
                $streamBuilder = new MultipartStreamBuilder($psr17Factory);

                /** @var array<string, File|UploadedFileInterface|SplFileInfo|StreamInterface|string|int|float|bool|array<int|string, File|UploadedFileInterface|SplFileInfo|StreamInterface|string|int|float|bool>> $parameters */
                $parameters = $this->parameters;

                foreach ($parameters as $key => $value) {
                    if (is_int($value) || is_float($value) || is_bool($value)) {
                        $value = $this->stringify($value);
                    }

                    if (is_array($value)) {
                        foreach ($value as $nestedKey => $nestedValue) {
                            if (is_int($nestedValue) || is_float($nestedValue) || is_bool($nestedValue)) {
                                $nestedValue = $this->stringify($nestedValue);
                            }

                            $nestedName = is_string($nestedKey) && is_string($nestedValue) ? $key.'['.$nestedKey.']' : $key.'[]';

                            if ($nestedValue instanceof UploadedFileInterface || $nestedValue instanceof SplFileInfo) {
                                $nestedValue = File::from($nestedValue);
                            }

                            if ($nestedValue instanceof File) {
                                $this->addFile($streamBuilder, $nestedName, $nestedValue);

                                continue;
                            }

                            $streamBuilder->addResource($nestedName, $nestedValue);
                        }

                        continue;
                    }

                    if ($value instanceof UploadedFileInterface || $value instanceof SplFileInfo) {
                        $value = File::from($value);
                    }

                    if ($value instanceof File) {
                        $this->addFile($streamBuilder, $key, $value);

                        continue;
                    }

                    $streamBuilder->addResource($key, $value);
                }

                $body = $streamBuilder->build();

                $headers = $headers->withContentType($this->contentType, '; boundary='.$streamBuilder->getBoundary());
            } else {
                $body = $psr17Factory->createStream(json_encode($this->parameters, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));
            }
        }

        $request = $psr17Factory->createRequest($this->method->value, $uri);

        if ($body instanceof StreamInterface) {
            $request = $request->withBody($body);
        }

        foreach ($headers->toArray() as $name => $value) {
            $request = $request->withHeader($name, $value);
        }

        return $request;
    }

    /**
     * Builds the query like the official SDKs: lists as "key[]", and booleans as "true" and "false".
     *
     * @param  array<int|string, mixed>  $parameters
     */
    private function buildQuery(array $parameters, ?string $prefix = null): string
    {
        $query = [];

        foreach ($parameters as $key => $value) {
            $name = match (true) {
                $prefix === null => (string) $key,
                array_is_list($parameters) => $prefix.'[]',
                default => $prefix.'['.$key.']',
            };

            if (is_array($value)) {
                $query[] = $this->buildQuery($value, $name);
            } elseif (is_scalar($value)) {
                $query[] = urlencode($name).'='.urlencode($this->stringify($value));
            }
        }

        return implode('&', array_filter($query, static fn (string $part): bool => $part !== ''));
    }

    private function addFile(MultipartStreamBuilder $streamBuilder, string $name, File $file): void
    {
        $filename = str_replace(["\r", "\n"], '', $file->filename);

        $streamBuilder->addResource($name, $file->contents, [
            'filename' => $filename,
            'headers' => [
                'Content-Disposition' => sprintf('form-data; name="%s"; filename="%s"', $name, addcslashes($filename, '"\\')),
            ],
        ]);
    }

    private function stringify(string|int|float|bool $value): string
    {
        return match ($value) {
            true => 'true',
            false => 'false',
            default => (string) $value,
        };
    }
}
