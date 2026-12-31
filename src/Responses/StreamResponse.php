<?php

namespace OpenAI\Responses;

use Generator;
use JsonException;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Contracts\ResponseStreamContract;
use OpenAI\Exceptions\ErrorException;
use OpenAI\Responses\Meta\MetaInformation;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

/**
 * @template TResponse
 *
 * @implements ResponseStreamContract<TResponse>
 */
final class StreamResponse implements ResponseHasMetaInformationContract, ResponseStreamContract
{
    private const STREAM_READ_SIZE = 64 * 1024;

    private const TRIM_CHARACTERS = " \n\r\t\v\0";

    private string $lineBuffer = '';

    /**
     * Creates a new Stream Response instance.
     *
     * @param  class-string<TResponse>  $responseClass
     */
    public function __construct(
        private readonly string $responseClass,
        private readonly ResponseInterface $response,
    ) {
        //
    }

    /**
     * {@inheritDoc}
     */
    public function getIterator(): Generator
    {
        $body = $this->response->getBody();
        $event = null;

        while (($line = $this->readLine($body)) !== null) {
            if (str_starts_with($line, 'event:')) {
                $event = trim(substr($line, strlen('event:')));

                unset($line);

                continue;
            }

            if (! str_starts_with($line, 'data:')) {
                if ($line === "\n" || $line === "\r\n") {
                    $event = null;
                }

                unset($line);

                continue;
            }

            $data = $this->dataFromLine($line);

            unset($line);

            if ($data === '[DONE]') {
                unset($data);

                break;
            }

            try {
                // Yield complete single-line payloads even if the server omits blank separators.
                $attributes = json_decode($data, associative: true, flags: JSON_THROW_ON_ERROR);
            } catch (JsonException) {
                [$data, $event] = $this->readMultilineData($body, $data, $event);
                $attributes = json_decode($data, associative: true, flags: JSON_THROW_ON_ERROR);
            }

            unset($data);

            /** @var array{error?: array{message?: string|array<int, string>, type?: ?string, status?: string|int|null, code?: string|int|null}, type?: string} $attributes */
            if (isset($attributes['error'])) {
                throw new ErrorException($attributes['error'], $this->response);
            }

            $skippableTypes = ['ping', 'keepalive', 'response.keep_alive'];

            if (isset($attributes['type']) && in_array($attributes['type'], $skippableTypes, strict: true)) {
                $event = null;

                unset($attributes);

                continue;
            }

            if ($event !== null) {
                $attributes['__event'] = $event;
            }

            $attributes['__meta'] = $this->meta();

            $streamEvent = $this->responseClass::from($attributes);

            $event = null;

            unset($attributes);

            yield $streamEvent;

            unset($streamEvent);
        }
    }

    /**
     * Collect the remaining data fields up to the next blank line.
     *
     * @return array{string, ?string}
     */
    private function readMultilineData(StreamInterface $stream, string $data, ?string $event): array
    {
        while (($line = $this->readLine($stream)) !== null && $line !== "\n" && $line !== "\r\n") {
            if (str_starts_with($line, 'data:')) {
                $data .= "\n".$this->dataFromLine($line);
            } elseif (str_starts_with($line, 'event:')) {
                $event = trim(substr($line, strlen('event:')));
            }
        }

        return [$data, $event];
    }

    /**
     * Extract and trim the data field without creating an intermediate copy.
     */
    private function dataFromLine(string $line): string
    {
        $start = strlen('data:');
        $end = strlen($line);

        while ($start < $end && str_contains(self::TRIM_CHARACTERS, $line[$start])) {
            $start++;
        }

        while ($end > $start && str_contains(self::TRIM_CHARACTERS, $line[$end - 1])) {
            $end--;
        }

        return substr($line, $start, $end - $start);
    }

    /**
     * Read the next chunk of the stream without waiting for more data than the server has sent.
     *
     * A PHP stream with a filter, such as the chunked HTTP body Guzzle streams, blocks a read until it can return the
     * whole length or the connection closes. A stream that is still open between events would then hold back events
     * it already received, so a non-seekable stream reads one byte and then only the bytes PHP has already buffered.
     */
    private function readChunk(StreamInterface $stream): string
    {
        if ($stream->isSeekable()) {
            return $stream->read(self::STREAM_READ_SIZE);
        }

        $buffered = $stream->getMetadata('unread_bytes');

        if (! is_int($buffered)) {
            return $stream->read(self::STREAM_READ_SIZE);
        }

        if ($buffered > 0) {
            return $stream->read(min($buffered, self::STREAM_READ_SIZE));
        }

        $chunk = $stream->read(1);
        $buffered = $stream->getMetadata('unread_bytes');

        if (is_int($buffered) && $buffered > 0) {
            $chunk .= $stream->read(min($buffered, self::STREAM_READ_SIZE - 1));
        }

        return $chunk;
    }

    /**
     * Read a line from the stream.
     */
    private function readLine(StreamInterface $stream): ?string
    {
        $newLinePosition = strpos($this->lineBuffer, "\n");

        if ($newLinePosition !== false) {
            $lineLength = $newLinePosition + 1;

            if ($lineLength === strlen($this->lineBuffer)) {
                $line = $this->lineBuffer;
                $this->lineBuffer = '';

                return $line;
            }

            $line = substr($this->lineBuffer, 0, $lineLength);
            $this->lineBuffer = substr($this->lineBuffer, $lineLength);

            return $line;
        }

        while (! $stream->eof()) {
            $chunk = $this->readChunk($stream);

            if ($chunk === '') {
                continue;
            }

            // Split the fresh chunk before appending it to avoid copying a large buffered line.
            $newLinePosition = strpos($chunk, "\n");

            if ($newLinePosition === false) {
                $this->lineBuffer .= $chunk;

                continue;
            }

            $lineLength = $newLinePosition + 1;
            $line = $this->lineBuffer;
            $this->lineBuffer = substr($chunk, $lineLength);

            if ($lineLength === strlen($chunk)) {
                $line .= $chunk;
            } else {
                $line .= substr($chunk, 0, $lineLength);
            }

            return $line;
        }

        if ($this->lineBuffer === '') {
            return null;
        }

        $line = $this->lineBuffer;
        $this->lineBuffer = '';

        return $line;
    }

    public function meta(): MetaInformation
    {
        return MetaInformation::from($this->response->getHeaders());
    }
}
