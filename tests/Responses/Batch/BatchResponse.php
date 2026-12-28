<?php

use OpenAI\Responses\Batches\BatchResponse;
use OpenAI\Responses\Batches\BatchResponseErrors;
use OpenAI\Responses\Batches\BatchResponseRequestCounts;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\Responses\CreateResponseUsage;

test('from', function () {
    $result = BatchResponse::from(batchResource(), meta());

    expect($result)
        ->toBeInstanceOf(BatchResponse::class)
        ->id->toBe('batch_abc123')
        ->object->toBe('batch')
        ->createdAt->toBe(1711471533)
        ->errors->toBeNull()
        ->status->toBe('completed')
        ->completionWindow->toBe('24h')
        ->requestCounts->toBeInstanceOf(BatchResponseRequestCounts::class)
        ->requestCounts->total->toBe(100)
        ->metadata->toBeArray()->toHaveCount(2)
        ->model->toBe('gpt-5-2025-08-07')
        ->usage->toBeInstanceOf(CreateResponseUsage::class)
        ->usage->inputTokens->toBe(1500)
        ->usage->inputTokensDetails->cachedTokens->toBe(1024)
        ->usage->outputTokens->toBe(500)
        ->usage->outputTokensDetails->reasoningTokens->toBe(300)
        ->usage->totalTokens->toBe(2000)
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('from without model and usage', function () {
    $attributes = batchResource();
    unset($attributes['model'], $attributes['usage']);

    $result = BatchResponse::from($attributes, meta());

    expect($result)
        ->model->toBeNull()
        ->usage->toBeNull()
        ->and($result->toArray())->toBe([...$attributes, 'model' => null, 'usage' => null]);
});

test('from a batch that has not started yet', function () {
    $attributes = [
        ...batchResource(),
        'status' => 'validating',
        'model' => null,
        'usage' => [
            'input_tokens' => 0,
            'input_tokens_details' => ['cached_tokens' => 0],
            'output_tokens' => 0,
            'output_tokens_details' => ['reasoning_tokens' => 0],
            'total_tokens' => 0,
        ],
    ];

    $result = BatchResponse::from($attributes, meta());

    expect($result->toArray())->toBe($attributes)
        ->and($result)
        ->model->toBeNull()
        ->usage->totalTokens->toBe(0);
});

test('from with errors', function () {
    $result = BatchResponse::from(batchResourceWithErrors(), meta());

    expect($result)
        ->toBeInstanceOf(BatchResponse::class)
        ->id->toBe('batch_abc123')
        ->errors->toBeInstanceOf(BatchResponseErrors::class)
        ->errors->object->toBe('list');
});

test('as array accessible', function () {
    $result = BatchResponse::from(batchResource(), meta());

    expect($result['id'])->toBe('batch_abc123');
});

test('to array', function () {
    $result = BatchResponse::from(batchResource(), meta());

    expect($result->toArray())
        ->toBe(batchResource());
});

test('fake', function () {
    $response = BatchResponse::fake();

    expect($response)
        ->id->toBe('batch_abc123');
});

test('fake with override', function () {
    $response = BatchResponse::fake([
        'id' => 'batch_1234',
    ]);

    expect($response)
        ->id->toBe('batch_1234');
});
