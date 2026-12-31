<?php

use OpenAI\Responses\Responses\CreateResponsePromptCacheDiagnostics;

test('from and to array with all values', function () {
    $attributes = [
        'type' => 'cache_miss',
        'reason' => 'tools_changed',
        'cache_missed_tokens' => 128,
        'comparison_reusable_tokens' => 512,
    ];

    $result = CreateResponsePromptCacheDiagnostics::from($attributes);

    expect($result)
        ->toBeInstanceOf(CreateResponsePromptCacheDiagnostics::class)
        ->type->toBe('cache_miss')
        ->reason->toBe('tools_changed')
        ->cacheMissedTokens->toBe(128)
        ->comparisonReusableTokens->toBe(512);

    expect($result->toArray())
        ->toBe($attributes);
});

test('from and to array with required values only', function () {
    $attributes = [
        'type' => 'cache_hit',
    ];

    $result = CreateResponsePromptCacheDiagnostics::from($attributes);

    expect($result)
        ->toBeInstanceOf(CreateResponsePromptCacheDiagnostics::class)
        ->type->toBe('cache_hit')
        ->reason->toBeNull()
        ->cacheMissedTokens->toBeNull()
        ->comparisonReusableTokens->toBeNull();

    expect($result->toArray())
        ->toBe($attributes);
});
