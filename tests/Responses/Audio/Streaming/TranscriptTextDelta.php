<?php

use OpenAI\Responses\Audio\Streaming\TranscriptTextDelta;

test('from with segment id', function () {
    $attributes = [
        'logprobs' => null,
        'delta' => 'Hi, I need help',
        'segment_id' => 'seg_002',
    ];

    $response = TranscriptTextDelta::from($attributes, meta());

    expect($response->toArray())
        ->toBe($attributes)
        ->and($response->segmentId)
        ->toBe('seg_002');
});
