<?php

use OpenAI\Resources\UploadParts;
use OpenAI\Resources\Uploads;
use OpenAI\Responses\Uploads\Parts\UploadPartResponse;
use OpenAI\Responses\Uploads\UploadResponse;
use OpenAI\Testing\ClientFake;

it('records an upload create request', function (): void {
    $fake = new ClientFake([UploadResponse::fake()]);
    $parameters = ['filename' => 'requests.jsonl', 'purpose' => 'batch', 'bytes' => 11, 'mime_type' => 'application/jsonl'];

    $fake->uploads()->create($parameters);

    $fake->assertSent(Uploads::class, fn ($method, $arguments): bool => $method === 'create' && $arguments === $parameters);
});

it('records an upload complete request', function (): void {
    $fake = new ClientFake([UploadResponse::fake()]);

    $fake->uploads()->complete('upload_abc123', ['part_ids' => ['part_1']]);

    $fake->assertSent(Uploads::class, fn ($method, $id, $parameters): bool => $method === 'complete' &&
        $id === 'upload_abc123' &&
        $parameters['part_ids'] === ['part_1']);
});

it('records an upload cancel request', function (): void {
    $fake = new ClientFake([UploadResponse::fake()]);

    $fake->uploads()->cancel('upload_abc123');

    $fake->assertSent(Uploads::class, fn ($method, $id): bool => $method === 'cancel' && $id === 'upload_abc123');
});

it('records an upload part create request', function (): void {
    $fake = new ClientFake([UploadPartResponse::fake()]);

    $fake->uploads()->parts()->create('upload_abc123', ['data' => 'hello']);

    $fake->assertSent(UploadParts::class, fn ($method, $uploadId, $parameters): bool => $method === 'create' &&
        $uploadId === 'upload_abc123' &&
        $parameters['data'] === 'hello');
});
