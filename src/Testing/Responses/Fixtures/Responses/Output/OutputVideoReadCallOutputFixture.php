<?php

namespace OpenAI\Testing\Responses\Fixtures\Responses\Output;

final class OutputVideoReadCallOutputFixture
{
    public const ATTRIBUTES = [
        'type' => 'video_read_call_output',
        'id' => 'vrco_123',
        'call_id' => 'call_123',
        'execution' => 'server',
        'status' => 'completed',
        'output' => [
            'frames' => [
                ['timestamp_seconds' => 1.5],
                ['timestamp_seconds' => 1.9, 'image_url' => 'data:image/jpeg;base64,/9j/4AAQ'],
            ],
            'audio' => ['start_seconds' => 1.5, 'audio_url' => 'data:audio/wav;base64,UklGRg=='],
        ],
    ];
}
