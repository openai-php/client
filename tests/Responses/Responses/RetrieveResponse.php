<?php

use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\Responses\CreateResponseFormat;
use OpenAI\Responses\Responses\CreateResponsePromptCacheDiagnostics;
use OpenAI\Responses\Responses\CreateResponsePromptCacheOptions;
use OpenAI\Responses\Responses\CreateResponseReasoning;
use OpenAI\Responses\Responses\CreateResponseToolUsage;
use OpenAI\Responses\Responses\CreateResponseUsage;
use OpenAI\Responses\Responses\RetrieveResponse;

test('from', function () {
    $result = RetrieveResponse::from(retrieveResponseResource(), meta());

    expect($result)
        ->toBeInstanceOf(RetrieveResponse::class)
        ->id->toBe('resp_67ccf18ef5fc8190b16dbee19bc54e5f087bb177ab789d5c')
        ->object->toBe('response')
        ->createdAt->toBe(1741484430)
        ->completedAt->toBe(1741484431)
        ->status->toBe('completed')
        ->error->toBeNull()
        ->incompleteDetails->toBeNull()
        ->instructions->toBeNull()
        ->maxOutputTokens->toBeNull()
        ->model->toBe('gpt-4o-2024-08-06')
        ->output->toBeArray()
        ->output->toHaveCount(2)
        ->parallelToolCalls->toBeTrue()
        ->previousResponseId->toBeNull()
        ->conversation->toBeNull()
        ->prompt->toBeNull()
        ->reasoning->toBeInstanceOf(CreateResponseReasoning::class)
        ->store->toBeTrue()
        ->temperature->toBe(1.0)
        ->text->toBeInstanceOf(CreateResponseFormat::class)
        ->toolChoice->toBe('auto')
        ->tools->toBeArray()
        ->tools->toHaveCount(5)
        ->topP->toBe(1.0)
        ->truncation->toBe('disabled')
        ->usage->toBeInstanceOf(CreateResponseUsage::class)
        ->user->toBeNull()
        ->metadata->toBe([]);

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('as array accessible', function () {
    $result = RetrieveResponse::from(retrieveResponseResource(), meta());

    expect($result['id'])->toBe('resp_67ccf18ef5fc8190b16dbee19bc54e5f087bb177ab789d5c');
});

test('to array', function () {
    $result = RetrieveResponse::from(retrieveResponseResource(), meta());

    expect($result->toArray())
        ->toBe(retrieveResponseResource());
});

test('fake', function () {
    $response = RetrieveResponse::fake();

    expect($response)
        ->id->toBe('resp_67ccf18ef5fc8190b16dbee19bc54e5f087bb177ab789d5c')
        ->object->toBe('response')
        ->status->toBe('completed');
});

test('fake with override', function () {
    $response = RetrieveResponse::fake([
        'id' => 'resp_1234',
        'object' => 'custom_response',
        'status' => 'failed',
    ]);

    expect($response)
        ->id->toBe('resp_1234')
        ->object->toBe('custom_response')
        ->status->toBe('failed');
});

test('from and to array with tool usage and prompt cache fields', function () {
    $fields = [
        'tool_usage' => [
            'image_gen' => [
                'input_tokens' => 120,
                'input_tokens_details' => ['image_tokens' => 80, 'text_tokens' => 40],
                'output_tokens' => 256,
                'total_tokens' => 376,
                'output_tokens_details' => ['image_tokens' => 256, 'text_tokens' => 0],
            ],
            'web_search' => ['num_requests' => 2],
        ],
        'prompt_cache_options' => ['mode' => 'implicit', 'ttl' => '12h', 'comparison_response_id' => 'resp_123'],
        'prompt_cache_retention' => '24h',
        'prompt_cache_diagnostics' => [
            'type' => 'cache_miss',
            'reason' => 'tools_changed',
            'cache_missed_tokens' => 128,
        ],
    ];

    $response = RetrieveResponse::from([...retrieveResponseResource(), ...$fields], meta());

    expect($response)
        ->toolUsage->toBeInstanceOf(CreateResponseToolUsage::class)
        ->promptCacheOptions->toBeInstanceOf(CreateResponsePromptCacheOptions::class)
        ->promptCacheRetention->toBe('24h')
        ->promptCacheDiagnostics->toBeInstanceOf(CreateResponsePromptCacheDiagnostics::class);

    expect($response->toolUsage)
        ->imageGen->totalTokens->toBe(376)
        ->webSearch->numRequests->toBe(2);

    expect($response->promptCacheOptions)
        ->mode->toBe('implicit')
        ->ttl->toBe('12h')
        ->comparisonResponseId->toBe('resp_123');

    expect($response->promptCacheDiagnostics)
        ->type->toBe('cache_miss')
        ->reason->toBe('tools_changed')
        ->cacheMissedTokens->toBe(128);

    expect(array_intersect_key($response->toArray(), $fields))->toBe($fields);
});

test('to array leaves out missing tool usage and prompt cache fields', function () {
    $fields = [
        'tool_usage' => null,
        'prompt_cache_options' => null,
        'prompt_cache_retention' => null,
        'prompt_cache_diagnostics' => null,
    ];

    expect(RetrieveResponse::from(retrieveResponseResource(), meta())->toArray())->not->toHaveKeys(array_keys($fields))
        ->and(RetrieveResponse::from([...retrieveResponseResource(), ...$fields], meta())->toArray())->not->toHaveKeys(array_keys($fields));
});

test('from and to array with moderation', function () {
    $attributes = [...retrieveResponseResource(), 'moderation' => responseModeration()];

    $response = RetrieveResponse::from($attributes, meta());

    expect($response->moderation->input->flagged)->toBeTrue();
    expect($response->toArray()['moderation'])->toEqual(responseModeration());
    expect(RetrieveResponse::from(retrieveResponseResource(), meta()))
        ->moderation->toBeNull()
        ->toArray()->not->toHaveKey('moderation');
});
