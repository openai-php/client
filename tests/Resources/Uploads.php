<?php

use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response as HttpResponse;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\Uploads\Parts\UploadPartResponse;
use OpenAI\Responses\Uploads\UploadResponse;
use OpenAI\ValueObjects\Transporter\Response;

test('create', function (): void {
    $parameters = [
        'filename' => 'requests.jsonl',
        'purpose' => 'batch',
        'bytes' => 11,
        'mime_type' => 'application/jsonl',
    ];
    $client = mockClient('POST', 'uploads', $parameters, Response::from(uploadResource(), metaHeaders()));

    $result = $client->uploads()->create($parameters);

    expect($result)
        ->toBeInstanceOf(UploadResponse::class)
        ->id->toBe('upload_abc123')
        ->status->toBe('pending')
        ->and($result->meta())->toBeInstanceOf(MetaInformation::class);
});

test('complete', function (): void {
    $parameters = ['part_ids' => ['part_1', 'part_2'], 'md5' => '5eb63bbbe01eeed093cb22bb8f5acdc3'];
    $client = mockClient('POST', 'uploads/upload_abc123/complete', $parameters, Response::from(completedUploadResource(), metaHeaders()));

    $result = $client->uploads()->complete('upload_abc123', $parameters);

    expect($result)
        ->toBeInstanceOf(UploadResponse::class)
        ->status->toBe('completed')
        ->and($result->file?->id)->toBe('file-XjGxS3KTG0uNmNOK362iJua3');
});

test('cancel', function (): void {
    $client = mockClient('POST', 'uploads/upload_abc123/cancel', [], Response::from([...uploadResource(), 'status' => 'cancelled'], metaHeaders()));

    expect($client->uploads()->cancel('upload_abc123'))
        ->toBeInstanceOf(UploadResponse::class)
        ->status->toBe('cancelled');
});

test('uploads a file in parts', function (): void {
    $history = [];
    $json = fn (array $body): HttpResponse => new HttpResponse(200, ['Content-Type' => 'application/json'], json_encode($body, JSON_THROW_ON_ERROR));
    $handler = HandlerStack::create(new MockHandler([
        $json(uploadResource()),
        $json(uploadPartResource('part_1')),
        $json(uploadPartResource('part_2')),
        $json(completedUploadResource()),
    ]));
    $handler->push(Middleware::history($history));
    $client = OpenAI::factory()->withApiKey('test-key')->withHttpClient(new HttpClient(['handler' => $handler]))->make();

    $file = fopen('php://memory', 'r+');
    fwrite($file, 'hello world');
    rewind($file);

    $upload = $client->uploads()->create([
        'filename' => 'requests.jsonl',
        'purpose' => 'batch',
        'bytes' => 11,
        'mime_type' => 'application/jsonl',
    ]);

    $parts = [];
    while (stream_copy_to_stream($file, $chunk = tmpfile(), 6) > 0) {
        rewind($chunk);
        $part = $client->uploads()->parts()->create($upload->id, ['data' => $chunk]);
        expect($part)->toBeInstanceOf(UploadPartResponse::class);
        $parts[] = $part->id;
    }

    $result = $client->uploads()->complete($upload->id, ['part_ids' => $parts]);

    expect($result->file?->id)->toBe('file-XjGxS3KTG0uNmNOK362iJua3')
        ->and($history)->toHaveCount(4)
        ->and(array_map(fn (array $entry): string => $entry['request']->getMethod().' '.$entry['request']->getUri()->getPath(), $history))->toBe([
            'POST /v1/uploads',
            'POST /v1/uploads/upload_abc123/parts',
            'POST /v1/uploads/upload_abc123/parts',
            'POST /v1/uploads/upload_abc123/complete',
        ])
        ->and((string) $history[3]['request']->getBody())->toBe('{"part_ids":["part_1","part_2"]}');

    foreach ([1 => 'hello ', 2 => 'world'] as $index => $content) {
        $request = $history[$index]['request'];

        expect($request->getHeaderLine('Content-Type'))->toStartWith('multipart/form-data; boundary=')
            ->and((string) $request->getBody())->toMatch('/Content-Disposition: form-data; name="data"; filename="[^"]+"\r\n(?:[^\r\n]+\r\n)*\r\n'.$content.'\r\n--/');
    }
});
