<?php

use OpenAI\Responses\Chat\CreateResponseUsage;
use OpenAI\Responses\Chat\CreateResponseUsageCompletionTokensDetails;
use OpenAI\Responses\Chat\CreateResponseUsagePromptTokensDetails;

test('from', function () {
    $result = CreateResponseUsage::from(chatCompletion()['usage']);

    expect($result)
        ->promptTokens->toBe(9)
        ->completionTokens->toBe(12)
        ->totalTokens->toBe(21)
        ->promptTokensDetails->toBeInstanceOf(CreateResponseUsagePromptTokensDetails::class)
        ->completionTokensDetails->toBeInstanceOf(CreateResponseUsageCompletionTokensDetails::class);
});

test('from (OpenRouter)', function () {
    $result = CreateResponseUsage::from(chatCompletionOpenRouter()['usage']);

    expect($result)
        ->promptTokens->toBe(13)
        ->completionTokens->toBe(20)
        ->totalTokens->toBe(33)
        ->promptTokensDetails->toBeNull()
        ->completionTokensDetails->toBeNull();
});

test('from (LiteLLM)', function () {
    $result = CreateResponseUsage::from(chatCompletionLiteLlmImage()['usage']);

    expect($result)
        ->promptTokens->toBe(21)
        ->completionTokens->toBe(36)
        ->totalTokens->toBe(57)
        ->promptTokensDetails->toBeInstanceOf(CreateResponseUsagePromptTokensDetails::class)
        ->completionTokensDetails->toBeNull();
});

test('from (OpenRouter OpenAI)', function () {
    $result = CreateResponseUsage::from(chatCompletionOpenRouterOpenAI()['usage']);

    expect($result)
        ->promptTokens->toBe(21)
        ->completionTokens->toBe(21)
        ->totalTokens->toBe(42)
        ->promptTokensDetails->toBeInstanceOf(CreateResponseUsagePromptTokensDetails::class)
        ->completionTokensDetails->toBeInstanceOf(CreateResponseUsageCompletionTokensDetails::class);
});

test('from (OpenRouter Google)', function () {
    $result = CreateResponseUsage::from(chatCompletionOpenRouterGoogle()['usage']);

    expect($result)
        ->promptTokens->toBe(10)
        ->completionTokens->toBe(138)
        ->totalTokens->toBe(148)
        ->promptTokensDetails->toBeNull()
        ->completionTokensDetails->toBeNull();
});

test('from (OpenRouter xAI)', function () {
    $result = CreateResponseUsage::from(chatCompletionOpenRouterXAI()['usage']);

    expect($result)
        ->promptTokens->toBe(21)
        ->completionTokens->toBe(36)
        ->totalTokens->toBe(392)
        ->promptTokensDetails->toBeInstanceOf(CreateResponseUsagePromptTokensDetails::class)
        ->completionTokensDetails->toBeInstanceOf(CreateResponseUsageCompletionTokensDetails::class);
});

test('to array', function () {
    $result = CreateResponseUsage::from(chatCompletion()['usage']);

    expect($result->toArray())
        ->toBe(chatCompletion()['usage']);
});

test('from with text and image tokens', function () {
    $usage = [
        'prompt_tokens' => 100,
        'completion_tokens' => 20,
        'total_tokens' => 120,
        'prompt_tokens_details' => [
            'cached_tokens' => 80,
            'text_tokens' => 93,
            'image_tokens' => 7,
        ],
        'completion_tokens_details' => [
            'reasoning_tokens' => 5,
            'text_tokens' => 15,
        ],
    ];

    $result = CreateResponseUsage::from($usage);

    expect($result)
        ->promptTokensDetails->textTokens->toBe(93)
        ->promptTokensDetails->imageTokens->toBe(7)
        ->completionTokensDetails->textTokens->toBe(15)
        ->and($result->toArray())->toBe($usage);
});
