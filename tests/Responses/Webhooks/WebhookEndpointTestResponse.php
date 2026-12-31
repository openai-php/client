<?php

use OpenAI\Responses\Webhooks\WebhookEndpointTestResponse;

test('from', function () {
    $result = WebhookEndpointTestResponse::from(webhookEndpointTestResource(), meta());

    expect($result)
        ->object->toBe('webhook_endpoint.test')
        ->webhookEndpointId->toBe('whe_abc123')
        ->eventType->toBe('response.completed')
        ->statusCode->toBe(404)
        ->success->toBeTrue();
});

test('as array accessible', function () {
    $result = WebhookEndpointTestResponse::from(webhookEndpointTestResource(), meta());

    expect($result['status_code'])
        ->toBe(404);
});

test('to array', function () {
    $result = WebhookEndpointTestResponse::from(webhookEndpointTestResource(), meta());

    expect($result->toArray())
        ->toBe(webhookEndpointTestResource());
});

test('fake', function () {
    $response = WebhookEndpointTestResponse::fake();

    expect($response)
        ->toBeInstanceOf(WebhookEndpointTestResponse::class)
        ->statusCode->toBe(200);
});
