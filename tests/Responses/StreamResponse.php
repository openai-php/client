<?php

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\StreamDecoratorTrait;
use GuzzleHttp\Psr7\Utils;
use OpenAI\Exceptions\ErrorException;
use OpenAI\Responses\Responses\CreateStreamedResponse;
use OpenAI\Responses\Responses\Output\OutputCompaction;
use OpenAI\Responses\StreamResponse;
use OpenAI\Responses\Threads\Runs\ThreadRunStreamResponse;
use Psr\Http\Message\StreamInterface;

final class StreamResponseReadTrackingStream implements StreamInterface
{
    use StreamDecoratorTrait;

    private StreamInterface $stream;

    public int $readCalls = 0;

    public int $largestRead = 0;

    public ?int $emptyReadCall = null;

    public ?int $maximumBytesPerRead = null;

    public function read($length): string
    {
        $this->readCalls++;
        $this->largestRead = max($this->largestRead, $length);

        if ($this->readCalls === $this->emptyReadCall) {
            return '';
        }

        if ($this->maximumBytesPerRead !== null) {
            $length = min($length, $this->maximumBytesPerRead);
        }

        return $this->stream->read($length);
    }
}

test('reads large SSE events in chunks without losing buffered events', function () {
    $largeEncryptedContent = str_repeat('a', 128 * 1024);

    $events = [
        [
            'type' => 'response.output_item.done',
            'output_index' => 0,
            'sequence_number' => 1,
            'item' => [
                'id' => 'cmp_large',
                'encrypted_content' => $largeEncryptedContent,
                'type' => 'compaction',
                'created_by' => 'user',
            ],
        ],
        [
            'type' => 'response.output_item.done',
            'output_index' => 1,
            'sequence_number' => 2,
            'item' => [
                'id' => 'cmp_buffered',
                'encrypted_content' => 'buffered content',
                'type' => 'compaction',
                'created_by' => 'user',
            ],
        ],
    ];

    $body = implode('', array_map(
        fn (array $event): string => "event: response.output_item.done\n".
            'data: '.json_encode($event, flags: JSON_THROW_ON_ERROR)."\n\n",
        $events,
    )).'data: [DONE]';

    $stream = new StreamResponseReadTrackingStream(Utils::streamFor($body));
    $response = new Response(body: $stream);
    $streamResponse = new StreamResponse(CreateStreamedResponse::class, $response);

    $result = iterator_to_array($streamResponse);

    expect($result)
        ->toHaveCount(2)
        ->and($result[0]->response->item)
        ->toBeInstanceOf(OutputCompaction::class)
        ->encryptedContent->toBe($largeEncryptedContent)
        ->and($result[1]->response->item)
        ->toBeInstanceOf(OutputCompaction::class)
        ->encryptedContent->toBe('buffered content')
        ->and($stream->largestRead)->toBe(64 * 1024)
        ->and($stream->readCalls)->toBeLessThan(10);
});

test('retries an empty read before EOF without losing the buffered line', function () {
    $attributes = [
        'type' => 'response.output_item.done',
        'output_index' => 0,
        'sequence_number' => 1,
        'item' => [
            'id' => 'cmp_after_empty_read',
            'encrypted_content' => 'complete content',
            'type' => 'compaction',
            'created_by' => 'user',
        ],
    ];
    $body = 'data: '.json_encode($attributes, flags: JSON_THROW_ON_ERROR)."\n";

    $stream = new StreamResponseReadTrackingStream(Utils::streamFor($body));
    $stream->maximumBytesPerRead = 10;
    $stream->emptyReadCall = 2;

    $response = new Response(body: $stream);
    $streamResponse = new StreamResponse(CreateStreamedResponse::class, $response);

    $result = iterator_to_array($streamResponse);

    expect($result)
        ->toHaveCount(1)
        ->and($result[0]->response->item)
        ->toBeInstanceOf(OutputCompaction::class)
        ->encryptedContent->toBe('complete content');
});

test('trims control characters surrounding streamed JSON data', function () {
    $attributes = [
        'type' => 'response.output_item.done',
        'output_index' => 0,
        'sequence_number' => 1,
        'item' => [
            'id' => 'cmp_with_trailing_null',
            'encrypted_content' => 'complete content',
            'type' => 'compaction',
            'created_by' => 'user',
        ],
    ];
    $body = 'data: '.json_encode($attributes, flags: JSON_THROW_ON_ERROR)."\0\n";

    $response = new Response(body: Utils::streamFor($body));
    $streamResponse = new StreamResponse(CreateStreamedResponse::class, $response);

    $result = iterator_to_array($streamResponse);

    expect($result)
        ->toHaveCount(1)
        ->and($result[0]->response->item)
        ->toBeInstanceOf(OutputCompaction::class)
        ->encryptedContent->toBe('complete content');
});

test('keeps the name of an SSE event with comments between data fields', function () {
    $body = <<<'SSE'
        event: thread.created
        : keep going
        id: 1
        data: {"id":"thread_named",
        : still here
        data: "object":"thread","created_at":123,"metadata":{}}

        data: [DONE]
        SSE;

    $stream = new StreamResponseReadTrackingStream(Utils::streamFor($body));
    $stream->maximumBytesPerRead = 9;
    $response = new StreamResponse(ThreadRunStreamResponse::class, new Response(body: $stream));
    $events = iterator_to_array($response);

    expect($events)->toHaveCount(1)
        ->and($events[0]->event)->toBe('thread.created')
        ->and($events[0]->response->id)->toBe('thread_named');
});

test('rejects malformed multiline JSON at the end of its event', function () {
    $frame = "data: {\ndata: invalid\n\n";
    $stream = new StreamResponseReadTrackingStream(Utils::streamFor($frame."data: [DONE]\n"));
    $stream->maximumBytesPerRead = 1;
    $response = new StreamResponse(CreateStreamedResponse::class, new Response(body: $stream));

    expect(fn (): array => iterator_to_array($response))->toThrow(JsonException::class)
        ->and($stream->tell())->toBe(strlen($frame));
});

final class StreamResponseOpenConnectionStream implements StreamInterface
{
    use StreamDecoratorTrait;

    private StreamInterface $stream;

    private bool $buffered;

    public function __construct(private string $received, bool $buffered)
    {
        $this->buffered = $buffered;
        $this->stream = Utils::streamFor('');
    }

    public function isSeekable(): bool
    {
        return false;
    }

    public function eof(): bool
    {
        return false;
    }

    public function getMetadata($key = null): mixed
    {
        return $key === 'unread_bytes' ? ($this->buffered ? strlen($this->received) : 0) : null;
    }

    public function read($length): string
    {
        if ($length > strlen($this->received)) {
            throw new RuntimeException("A read of $length bytes would wait for the connection to close.");
        }

        $this->buffered = true;
        $chunk = substr($this->received, 0, $length);
        $this->received = substr($this->received, $length);

        return $chunk;
    }
}

test('yields an event while the connection stays open for the next one', function (bool $buffered) {
    $attributes = [
        'type' => 'response.output_item.done',
        'output_index' => 0,
        'sequence_number' => 1,
        'item' => [
            'id' => 'cmp_open_connection',
            'encrypted_content' => 'complete content',
            'type' => 'compaction',
            'created_by' => 'user',
        ],
    ];
    $stream = new StreamResponseOpenConnectionStream('data: '.json_encode($attributes, flags: JSON_THROW_ON_ERROR)."\n\n", $buffered);

    $streamResponse = new StreamResponse(CreateStreamedResponse::class, new Response(body: $stream));

    expect($streamResponse->getIterator()->current()->response->item)
        ->toBeInstanceOf(OutputCompaction::class)
        ->id->toBe('cmp_open_connection');
})->with([
    'already buffered' => true,
    'not yet buffered' => false,
]);

test('error type may be a gemini status in a streamed error', function () {
    $body = 'data: '.json_encode([
        'error' => [
            'code' => 400,
            'message' => 'Invalid JSON payload received.',
            'status' => 'INVALID_ARGUMENT',
        ],
    ], flags: JSON_THROW_ON_ERROR)."\n\n";

    $streamResponse = new StreamResponse(CreateStreamedResponse::class, new Response(body: Utils::streamFor($body)));

    expect(fn (): array => iterator_to_array($streamResponse))
        ->toThrow(function (ErrorException $e) {
            expect($e->getErrorMessage())->toBe('Invalid JSON payload received.')
                ->and($e->getErrorType())->toBe('INVALID_ARGUMENT');
        });
});
