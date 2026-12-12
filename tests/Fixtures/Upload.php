<?php

/**
 * @return array<string, mixed>
 */
function uploadResource(): array
{
    return [
        'id' => 'upload_abc123',
        'object' => 'upload',
        'bytes' => 11,
        'created_at' => 1719184911,
        'expires_at' => 1719188511,
        'filename' => 'requests.jsonl',
        'purpose' => 'batch',
        'status' => 'pending',
        'file' => null,
    ];
}

/**
 * @return array<string, mixed>
 */
function completedUploadResource(): array
{
    return [
        ...uploadResource(),
        'status' => 'completed',
        'file' => fileResource(),
    ];
}

/**
 * @return array<string, mixed>
 */
function uploadPartResource(string $id = 'part_def456'): array
{
    return [
        'id' => $id,
        'object' => 'upload.part',
        'created_at' => 1719185911,
        'upload_id' => 'upload_abc123',
    ];
}
