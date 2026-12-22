<?php

use OpenAI\Responses\Uploads\Parts\UploadPartResponse;

test('from', function (): void {
    expect(UploadPartResponse::from(uploadPartResource(), meta()))
        ->id->toBe('part_def456')
        ->object->toBe('upload.part')
        ->createdAt->toBe(1719185911)
        ->uploadId->toBe('upload_abc123');
});

test('as array accessible', function (): void {
    expect(UploadPartResponse::from(uploadPartResource(), meta())['upload_id'])->toBe('upload_abc123');
});

test('to array', function (): void {
    expect(UploadPartResponse::from(uploadPartResource(), meta())->toArray())->toBe(uploadPartResource());
});

test('fake', function (): void {
    expect(UploadPartResponse::fake(['id' => 'part_1']))
        ->toBeInstanceOf(UploadPartResponse::class)
        ->id->toBe('part_1');
});
