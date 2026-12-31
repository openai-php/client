<?php

use OpenAI\Responses\Responses\CreateResponseToolUsage;
use OpenAI\Responses\Responses\CreateResponseToolUsageImageGen;
use OpenAI\Responses\Responses\CreateResponseToolUsageImageGenCachedTokensDetails;
use OpenAI\Responses\Responses\CreateResponseToolUsageImageGenTokensDetails;
use OpenAI\Responses\Responses\CreateResponseToolUsageWebSearch;

test('from and to array with all values', function () {
    $attributes = [
        'image_gen' => [
            'input_tokens' => 120,
            'input_tokens_details' => ['image_tokens' => 80, 'text_tokens' => 40],
            'output_tokens' => 256,
            'total_tokens' => 376,
            'cached_tokens' => 64,
            'cached_tokens_details' => ['cached_image_tokens' => 48, 'cached_text_tokens' => 16],
            'output_tokens_details' => ['image_tokens' => 256, 'text_tokens' => 0],
        ],
        'web_search' => [
            'num_requests' => 2,
        ],
    ];

    $result = CreateResponseToolUsage::from($attributes);

    expect($result)
        ->toBeInstanceOf(CreateResponseToolUsage::class)
        ->imageGen->toBeInstanceOf(CreateResponseToolUsageImageGen::class)
        ->webSearch->toBeInstanceOf(CreateResponseToolUsageWebSearch::class);

    expect($result->imageGen)
        ->inputTokens->toBe(120)
        ->inputTokensDetails->toBeInstanceOf(CreateResponseToolUsageImageGenTokensDetails::class)
        ->outputTokens->toBe(256)
        ->totalTokens->toBe(376)
        ->cachedTokens->toBe(64)
        ->cachedTokensDetails->toBeInstanceOf(CreateResponseToolUsageImageGenCachedTokensDetails::class)
        ->outputTokensDetails->toBeInstanceOf(CreateResponseToolUsageImageGenTokensDetails::class);

    expect($result->imageGen->inputTokensDetails)
        ->imageTokens->toBe(80)
        ->textTokens->toBe(40);

    expect($result->imageGen->cachedTokensDetails)
        ->cachedImageTokens->toBe(48)
        ->cachedTextTokens->toBe(16);

    expect($result->imageGen->outputTokensDetails)
        ->imageTokens->toBe(256)
        ->textTokens->toBe(0);

    expect($result->webSearch)
        ->numRequests->toBe(2);

    expect($result->toArray())
        ->toBe($attributes);
});

test('from and to array with required values only', function () {
    $attributes = [
        'image_gen' => [
            'input_tokens' => 120,
            'input_tokens_details' => ['image_tokens' => 80, 'text_tokens' => 40],
            'output_tokens' => 256,
            'total_tokens' => 376,
        ],
        'web_search' => [
            'num_requests' => 0,
        ],
    ];

    $result = CreateResponseToolUsage::from($attributes);

    expect($result->imageGen)
        ->inputTokens->toBe(120)
        ->outputTokens->toBe(256)
        ->totalTokens->toBe(376)
        ->cachedTokens->toBeNull()
        ->cachedTokensDetails->toBeNull()
        ->outputTokensDetails->toBeNull();

    expect($result->webSearch)
        ->numRequests->toBe(0);

    expect($result->toArray())
        ->toBe($attributes);
});
