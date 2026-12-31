<?php

use OpenAI\Responses\Responses\CreateResponsePromptCacheOptions;

test('from and to array with all values', function () {
    $attributes = [
        'mode' => 'explicit',
        'ttl' => '12h',
        'comparison_response_id' => 'resp_123',
    ];

    $result = CreateResponsePromptCacheOptions::from($attributes);

    expect($result)
        ->toBeInstanceOf(CreateResponsePromptCacheOptions::class)
        ->mode->toBe('explicit')
        ->ttl->toBe('12h')
        ->comparisonResponseId->toBe('resp_123');

    expect($result->toArray())
        ->toBe($attributes);
});

test('from and to array with required values only', function () {
    $attributes = [
        'mode' => 'implicit',
        'ttl' => '30m',
    ];

    $result = CreateResponsePromptCacheOptions::from($attributes);

    expect($result)
        ->toBeInstanceOf(CreateResponsePromptCacheOptions::class)
        ->mode->toBe('implicit')
        ->ttl->toBe('30m')
        ->comparisonResponseId->toBeNull();

    expect($result->toArray())
        ->toBe($attributes);
});
