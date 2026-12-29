<?php

use OpenAI\Responses\Webhooks\WebhookEndpointResponse;

test('from', function () {
    $result = WebhookEndpointResponse::from(webhookEndpointResource(), meta());

    expect($result)
        ->id->toBe('whe_abc123')
        ->object->toBe('webhook_endpoint')
        ->createdAt->toBe(1760000000)
        ->name->toBe('Production')
        ->url->toBe('https://example.com/webhooks/openai')
        ->eventTypes->toBe(['response.completed', 'batch.completed'])
        ->signingSecretHint->toBe('whsec_***')
        ->updatedAt->toBe(1760000100);
});

test('from without a secret hint and an update time', function () {
    $attributes = webhookEndpointResource();
    $attributes['signing_secret_hint'] = null;
    unset($attributes['updated_at']);

    $result = WebhookEndpointResponse::from($attributes, meta());

    expect($result)
        ->signingSecretHint->toBeNull()
        ->updatedAt->toBeNull();
});

test('as array accessible', function () {
    $result = WebhookEndpointResponse::from(webhookEndpointResource(), meta());

    expect($result['url'])
        ->toBe('https://example.com/webhooks/openai');
});

test('to array', function () {
    $result = WebhookEndpointResponse::from(webhookEndpointResource(), meta());

    expect($result->toArray())
        ->toBe(webhookEndpointResource());
});

test('fake', function () {
    $response = WebhookEndpointResponse::fake();

    expect($response)
        ->toBeInstanceOf(WebhookEndpointResponse::class)
        ->object->toBe('webhook_endpoint');
});
