<?php

use OpenAI\Responses\Usage\UsageCompletionsResult;
use OpenAI\Responses\Usage\UsageCostsResult;
use OpenAI\Responses\Usage\UsageResponse;
use OpenAI\Responses\Usage\UsageResponseBucket;

test('from', function () {
    $result = UsageResponse::from(usageResource(), meta());

    expect($result)
        ->object->toBe('page')
        ->hasMore->toBeTrue()
        ->nextPage->toBe('page_AAAAAGdGxdEiJdKOAAAAAGcqsYA=')
        ->and($result->data[0])->toBeInstanceOf(UsageResponseBucket::class)
        ->object->toBe('bucket')
        ->startTime->toBe(1796256000)
        ->endTime->toBe(1796342400)
        ->and($result->data[0]->results[0])
        ->inputTokens->toBe(5000)
        ->inputCacheWrite30mTokens->toBe(150)
        ->outputTokens->toBe(1000)
        ->numModelRequests->toBe(5)
        ->projectId->toBe('proj_abc')
        ->batch->toBeFalse()
        ->completionWindow->toBe('2h');
});

test('from costs', function () {
    $result = UsageResponse::from(usageResource('costs'), meta())->data[0]->results[0];

    expect($result)
        ->toBeInstanceOf(UsageCostsResult::class)
        ->lineItem->toBe('gpt-6.3-astra, input_tokens')
        ->quantity->toBe(10000.0)
        ->and($result->amount->value)->toBe(0.06)
        ->and($result->amount->currency)->toBe('usd');
});

test('from costs with an amount in a string', function () {
    $attributes = usageResource('costs');
    $attributes['data'][0]['results'][0]['amount']['value'] = '0.0612500000';

    expect(UsageResponse::from($attributes, meta())->data[0]->results[0]->amount->value)->toBe(0.06125);
});

test('from a result without grouping', function () {
    $attributes = usageResource();
    $attributes['data'][0]['results'] = [[
        'object' => 'organization.usage.completions.result',
        'input_tokens' => 1000,
        'output_tokens' => 500,
        'num_model_requests' => 5,
    ]];

    expect(UsageResponse::from($attributes, meta())->data[0]->results[0])
        ->inputTokens->toBe(1000)
        ->inputCachedTokens->toBeNull()
        ->model->toBeNull()
        ->batch->toBeNull();
});

test('as array accessible', function () {
    $result = UsageResponse::from(usageResource(), meta());

    expect($result['data'][0]['results'][0]['input_tokens'])->toBe(5000)
        ->and($result->data[0]['start_time'])->toBe(1796256000)
        ->and($result->data[0]->results[0]['num_model_requests'])->toBe(5);
});

test('to array', function (string $type) {
    expect(UsageResponse::from(usageResource($type), meta())->toArray())->toBe(usageResource($type));
})->with(fn () => array_keys(usageResults()));

test('fake', function () {
    $response = UsageResponse::fake([
        'data' => [['results' => [['input_tokens' => 42, 'model' => 'gpt-6.3-astra']]]],
        'has_more' => true,
    ]);

    expect($response->hasMore)->toBeTrue()
        ->and($response->data[0]->results[0])
        ->toBeInstanceOf(UsageCompletionsResult::class)
        ->inputTokens->toBe(42)
        ->model->toBe('gpt-6.3-astra');
});

test('fake costs', function () {
    $response = UsageResponse::fake(['data' => [['results' => [usageResults()['costs']]]]]);

    expect($response->data[0]->results[0])->toBeInstanceOf(UsageCostsResult::class);
});
