<?php

namespace OpenAI\Testing\Responses\Fixtures\Uploads;

final class UploadResponseFixture
{
    public const ATTRIBUTES = [
        'id' => 'upload_abc123',
        'object' => 'upload',
        'bytes' => 1_147_483_648,
        'created_at' => 1_719_184_911,
        'expires_at' => 1_719_188_511,
        'filename' => 'requests.jsonl',
        'purpose' => 'batch',
        'status' => 'pending',
        'file' => null,
    ];
}
