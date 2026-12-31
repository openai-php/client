<?php

use OpenAI\Responses\Webhooks\WebhookEndpointDeleteResponse;

test('from', function () {
    $result = WebhookEndpointDeleteResponse::from(webhookEndpointDeleteResource(), meta());

    expect($result)
        ->id->toBe('whe_abc123')
        ->object->toBe('webhook_endpoint.deleted')
        ->deleted->toBeTrue();
});

test('as array accessible', function () {
    $result = WebhookEndpointDeleteResponse::from(webhookEndpointDeleteResource(), meta());

    expect($result['deleted'])
        ->toBeTrue();
});

test('to array', function () {
    $result = WebhookEndpointDeleteResponse::from(webhookEndpointDeleteResource(), meta());

    expect($result->toArray())
        ->toBe(webhookEndpointDeleteResource());
});

test('fake', function () {
    $response = WebhookEndpointDeleteResponse::fake();

    expect($response)
        ->toBeInstanceOf(WebhookEndpointDeleteResponse::class)
        ->deleted->toBeTrue();
});
