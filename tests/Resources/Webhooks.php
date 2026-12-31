<?php

use OpenAI\Enums\Webhooks\WebhookEvent;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\Webhooks\WebhookEndpointDeleteResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointListResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointTestResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointWithSecretResponse;
use OpenAI\ValueObjects\Transporter\Response;

test('create', function () {
    $client = mockClient('POST', 'webhook_endpoints', [
        'name' => 'Production',
        'url' => 'https://example.com/webhooks/openai',
        'event_types' => ['response.completed', 'batch.completed'],
    ], Response::from(webhookEndpointWithSecretResource(), metaHeaders()));

    $result = $client->webhooks()->create([
        'name' => 'Production',
        'url' => 'https://example.com/webhooks/openai',
        'event_types' => [WebhookEvent::ResponseCompleted, WebhookEvent::BatchCompleted],
    ]);

    expect($result)
        ->toBeInstanceOf(WebhookEndpointWithSecretResponse::class)
        ->id->toBe('whe_abc123')
        ->object->toBe('webhook_endpoint')
        ->createdAt->toBe(1760000000)
        ->name->toBe('Production')
        ->url->toBe('https://example.com/webhooks/openai')
        ->eventTypes->toBe(['response.completed', 'batch.completed'])
        ->signingSecretHint->toBe('whsec_***')
        ->updatedAt->toBe(1760000100)
        ->signingSecret->toBe('whsec_dGVzdC1zaWduaW5nLXNlY3JldA==');

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('list', function () {
    $client = mockClient('GET', 'webhook_endpoints', [
        'limit' => 2,
        'after' => 'whe_xyz789',
    ], Response::from(webhookEndpointListResource(), metaHeaders()));

    $result = $client->webhooks()->list([
        'limit' => 2,
        'after' => 'whe_xyz789',
    ]);

    expect($result)
        ->toBeInstanceOf(WebhookEndpointListResponse::class)
        ->object->toBe('list')
        ->data->toBeArray()->toHaveCount(2)
        ->data->each->toBeInstanceOf(WebhookEndpointResponse::class)
        ->firstId->toBe('whe_abc123')
        ->lastId->toBe('whe_def456')
        ->hasMore->toBeTrue();

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('retrieve', function () {
    $client = mockClient('GET', 'webhook_endpoints/whe_abc123', [], Response::from(webhookEndpointResource(), metaHeaders()));

    $result = $client->webhooks()->retrieve('whe_abc123');

    expect($result)
        ->toBeInstanceOf(WebhookEndpointResponse::class)
        ->id->toBe('whe_abc123')
        ->name->toBe('Production');

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('update', function () {
    $client = mockClient('POST', 'webhook_endpoints/whe_abc123', [
        'event_types' => ['response.completed', 'batch.completed'],
    ], Response::from(webhookEndpointResource(), metaHeaders()));

    $result = $client->webhooks()->update('whe_abc123', [
        'event_types' => ['response.completed', 'batch.completed'],
    ]);

    expect($result)
        ->toBeInstanceOf(WebhookEndpointResponse::class)
        ->eventTypes->toBe(['response.completed', 'batch.completed']);

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('delete', function () {
    $client = mockClient('DELETE', 'webhook_endpoints/whe_abc123', [], Response::from(webhookEndpointDeleteResource(), metaHeaders()));

    $result = $client->webhooks()->delete('whe_abc123');

    expect($result)
        ->toBeInstanceOf(WebhookEndpointDeleteResponse::class)
        ->id->toBe('whe_abc123')
        ->object->toBe('webhook_endpoint.deleted')
        ->deleted->toBeTrue();

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('rotate secret', function (array $parameters, bool $keepOldSecret) {
    $client = mockClient('POST', 'webhook_endpoints/whe_abc123/rotate_secret', [
        'keep_old_secret_active_for_24_hours' => $keepOldSecret,
    ], Response::from(webhookEndpointWithSecretResource(), metaHeaders()));

    $result = $client->webhooks()->rotateSecret('whe_abc123', $parameters);

    expect($result)
        ->toBeInstanceOf(WebhookEndpointWithSecretResponse::class)
        ->id->toBe('whe_abc123')
        ->signingSecret->toBe('whsec_dGVzdC1zaWduaW5nLXNlY3JldA==');

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
})->with([
    'without parameters' => [[], false],
    'keeping the old secret for 24 hours' => [['keep_old_secret_active_for_24_hours' => true], true],
]);

test('test', function () {
    $client = mockClient('POST', 'webhook_endpoints/whe_abc123/test', [
        'event_type' => 'response.completed',
    ], Response::from(webhookEndpointTestResource(), metaHeaders()));

    $result = $client->webhooks()->test('whe_abc123', [
        'event_type' => WebhookEvent::ResponseCompleted,
    ]);

    expect($result)
        ->toBeInstanceOf(WebhookEndpointTestResponse::class)
        ->object->toBe('webhook_endpoint.test')
        ->webhookEndpointId->toBe('whe_abc123')
        ->eventType->toBe('response.completed')
        ->statusCode->toBe(404)
        ->success->toBeTrue();

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});
