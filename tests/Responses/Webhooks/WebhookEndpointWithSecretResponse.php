<?php

use Http\Discovery\Psr17Factory;
use OpenAI\Responses\Webhooks\WebhookEndpointWithSecretResponse;
use OpenAI\Webhooks\WebhookSignatureVerifier;

test('from', function () {
    $result = WebhookEndpointWithSecretResponse::from(webhookEndpointWithSecretResource(), meta());

    expect($result)
        ->id->toBe('whe_abc123')
        ->object->toBe('webhook_endpoint')
        ->createdAt->toBe(1760000000)
        ->name->toBe('Production')
        ->url->toBe('https://example.com/webhooks/openai')
        ->eventTypes->toBe(['response.completed', 'batch.completed'])
        ->signingSecretHint->toBe('whsec_***')
        ->updatedAt->toBe(1760000100)
        ->signingSecret->toBe('whsec_dGVzdC1zaWduaW5nLXNlY3JldA==');
});

test('from without a secret hint and an update time', function () {
    $attributes = webhookEndpointWithSecretResource();
    $attributes['signing_secret_hint'] = null;
    unset($attributes['updated_at']);

    $result = WebhookEndpointWithSecretResponse::from($attributes, meta());

    expect($result)
        ->signingSecretHint->toBeNull()
        ->updatedAt->toBeNull()
        ->signingSecret->toBe('whsec_dGVzdC1zaWduaW5nLXNlY3JldA==');
});

test('as array accessible', function () {
    $result = WebhookEndpointWithSecretResponse::from(webhookEndpointWithSecretResource(), meta());

    expect($result['signing_secret'])
        ->toBe('whsec_dGVzdC1zaWduaW5nLXNlY3JldA==');
});

test('to array', function () {
    $result = WebhookEndpointWithSecretResponse::from(webhookEndpointWithSecretResource(), meta());

    expect($result->toArray())
        ->toBe(webhookEndpointWithSecretResource());
});

test('the signing secret verifies a signed webhook', function () {
    $result = WebhookEndpointWithSecretResponse::from(webhookEndpointWithSecretResource(), meta());

    $timestamp = time();
    $signature = base64_encode(hash_hmac('sha256', "msg_123.{$timestamp}.{}", 'test-signing-secret', binary: true));

    $factory = new Psr17Factory;
    $request = $factory->createServerRequest('POST', $result->url)
        ->withHeader('webhook-id', 'msg_123')
        ->withHeader('webhook-timestamp', (string) $timestamp)
        ->withHeader('webhook-signature', "v1,{$signature}")
        ->withBody($factory->createStream('{}'));

    (new WebhookSignatureVerifier($result->signingSecret))->verify($request);
})->throwsNoExceptions();

test('fake', function () {
    $response = WebhookEndpointWithSecretResponse::fake([
        'signing_secret' => 'whsec_ZmFrZQ==',
    ]);

    expect($response)
        ->toBeInstanceOf(WebhookEndpointWithSecretResponse::class)
        ->id->toBe('whe_abc123')
        ->signingSecret->toBe('whsec_ZmFrZQ==');
});
