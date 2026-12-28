<?php

use OpenAI\Responses\Files\RetrieveResponse;
use OpenAI\Responses\Uploads\UploadResponse;

test('from', function () {
    $result = UploadResponse::from(uploadResource(), meta());

    expect($result)
        ->id->toBe('upload_abc123')
        ->object->toBe('upload')
        ->bytes->toBe(11)
        ->createdAt->toBe(1719184911)
        ->expiresAt->toBe(1719188511)
        ->filename->toBe('requests.jsonl')
        ->purpose->toBe('batch')
        ->status->toBe('pending')
        ->file->toBeNull();
});

test('from a completed upload', function () {
    $result = UploadResponse::from(completedUploadResource(), meta());

    expect($result->status)->toBe('completed')
        ->and($result->file)->toBeInstanceOf(RetrieveResponse::class)
        ->and($result->file?->id)->toBe('file-XjGxS3KTG0uNmNOK362iJua3');
});

test('from without a file key', function () {
    $attributes = uploadResource();
    unset($attributes['file']);

    expect(UploadResponse::from($attributes, meta())->file)->toBeNull();
});

test('as array accessible', function () {
    $result = UploadResponse::from(completedUploadResource(), meta());

    expect($result['file']['id'])->toBe('file-XjGxS3KTG0uNmNOK362iJua3');
});

test('to array', function (array $attributes) {
    expect(UploadResponse::from($attributes, meta())->toArray())->toBe($attributes);
})->with([
    'pending' => fn (): array => uploadResource(),
    'completed' => fn (): array => completedUploadResource(),
]);

test('fake', function () {
    expect(UploadResponse::fake(['status' => 'cancelled']))
        ->toBeInstanceOf(UploadResponse::class)
        ->status->toBe('cancelled');
});

test('fake a completed upload', function () {
    expect(UploadResponse::fake(['status' => 'completed', 'file' => fileResource()])->file)
        ->toBeInstanceOf(RetrieveResponse::class);
});
