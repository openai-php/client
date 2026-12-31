<?php

use OpenAI\Responses\Webhooks\WebhookEndpointListResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointResponse;

test('from', function () {
    $result = WebhookEndpointListResponse::from(webhookEndpointListResource(), meta());

    expect($result)
        ->object->toBe('list')
        ->data->toBeArray()->toHaveCount(2)
        ->data->each->toBeInstanceOf(WebhookEndpointResponse::class)
        ->firstId->toBe('whe_abc123')
        ->lastId->toBe('whe_def456')
        ->hasMore->toBeTrue();
});

test('from an empty page', function () {
    $result = WebhookEndpointListResponse::from([
        'object' => 'list',
        'data' => [],
        'first_id' => null,
        'last_id' => null,
        'has_more' => false,
    ], meta());

    expect($result)
        ->data->toBe([])
        ->firstId->toBeNull()
        ->lastId->toBeNull()
        ->hasMore->toBeFalse();
});

test('as array accessible', function () {
    $result = WebhookEndpointListResponse::from(webhookEndpointListResource(), meta());

    expect($result['data'][1]['name'])
        ->toBe('Staging');
});

test('to array', function () {
    $result = WebhookEndpointListResponse::from(webhookEndpointListResource(), meta());

    expect($result->toArray())
        ->toBe(webhookEndpointListResource());
});

test('fake', function () {
    $response = WebhookEndpointListResponse::fake();

    expect($response)
        ->toBeInstanceOf(WebhookEndpointListResponse::class)
        ->data->each->toBeInstanceOf(WebhookEndpointResponse::class);
});
