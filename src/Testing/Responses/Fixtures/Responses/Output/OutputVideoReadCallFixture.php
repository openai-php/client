<?php

namespace OpenAI\Testing\Responses\Fixtures\Responses\Output;

final class OutputVideoReadCallFixture
{
    public const ATTRIBUTES = [
        'type' => 'video_read_call',
        'id' => 'vrc_123',
        'call_id' => 'call_123',
        'status' => 'completed',
        'execution' => 'server',
        'file_id' => 'file-abc123',
        'start_seconds' => 1.5,
        'end_seconds' => 3.25,
        'modalities' => ['frames', 'audio'],
        'frames' => [
            'fps' => 2.5,
            'size' => ['width' => 768, 'height' => 432],
            'crop' => ['width' => 960, 'height' => 540, 'x' => 100, 'y' => 0],
        ],
        'compression' => 0.05,
    ];
}
