<?php

namespace OpenAI\Testing\Responses\Fixtures\Responses\Output;

final class OutputVideoMetadataCallOutputFixture
{
    public const ATTRIBUTES = [
        'type' => 'video_metadata_call_output',
        'id' => 'vmco_123',
        'call_id' => 'call_meta',
        'execution' => 'client',
        'output' => [
            'duration_seconds' => 12.5,
            'width' => 1920,
            'height' => 1080,
            'has_audio' => true,
            'source_fps' => 29.97,
        ],
    ];
}
