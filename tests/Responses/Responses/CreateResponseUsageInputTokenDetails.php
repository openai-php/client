<?php

use OpenAI\Responses\Responses\CreateResponseUsageCacheWriteTokensDetails;
use OpenAI\Responses\Responses\CreateResponseUsageInputTokenDetails;

test('from', function () {
    $result = CreateResponseUsageInputTokenDetails::from(createResponseResource()['usage']['input_tokens_details']);

    expect($result)
        ->cachedTokens->toBe(0)
        ->cacheWriteTokens->toBe(128);
});

test('to array', function () {
    $result = CreateResponseUsageInputTokenDetails::from(createResponseResource()['usage']['input_tokens_details']);

    expect($result->toArray())
        ->toBe(createResponseResource()['usage']['input_tokens_details']);
});

test('from with cache write tokens details', function () {
    $attributes = [
        'cached_tokens' => 0,
        'cache_write_tokens' => 1200,
        'cache_write_tokens_details' => ['ttl_30m_tokens' => 200, 'ttl_12h_tokens' => 1000],
    ];

    $result = CreateResponseUsageInputTokenDetails::from($attributes);

    expect($result->cacheWriteTokensDetails)
        ->toBeInstanceOf(CreateResponseUsageCacheWriteTokensDetails::class)
        ->ttl30mTokens->toBe(200)
        ->ttl12hTokens->toBe(1000);

    expect($result->toArray())
        ->toBe($attributes);
});
