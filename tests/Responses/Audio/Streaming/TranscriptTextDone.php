<?php

use OpenAI\Responses\Audio\Streaming\TranscriptTextDone;
use OpenAI\Responses\Audio\TranscriptionResponseUsage;

test('from with languages and usage', function () {
    $attributes = [
        'logprobs' => null,
        'text' => 'Hello',
        'languages' => [
            ['code' => 'en'],
        ],
        'usage' => [
            'type' => 'tokens',
            'input_tokens' => 14,
            'input_token_details' => [
                'text_tokens' => 0,
                'audio_tokens' => 14,
            ],
            'output_tokens' => 45,
            'total_tokens' => 59,
        ],
    ];

    $response = TranscriptTextDone::from($attributes, meta());

    expect($response->toArray())
        ->toBe($attributes)
        ->and($response)
        ->languages->toBe([['code' => 'en']])
        ->usage->toBeInstanceOf(TranscriptionResponseUsage::class)
        ->usage->totalTokens->toBe(59);
});
