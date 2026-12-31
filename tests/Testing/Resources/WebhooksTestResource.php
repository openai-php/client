<?php

use OpenAI\Resources\Webhooks;
use OpenAI\Responses\Webhooks\WebhookEndpointDeleteResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointListResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointTestResponse;
use OpenAI\Responses\Webhooks\WebhookEndpointWithSecretResponse;
use OpenAI\Testing\ClientFake;

it('records a webhooks create request', function () {
    $fake = new ClientFake([
        WebhookEndpointWithSecretResponse::fake(),
    ]);

    $fake->webhooks()->create([
        'name' => 'Production',
    ]);

    $fake->assertSent(Webhooks::class, function ($method, $parameters): bool {
        return $method === 'create' &&
            $parameters['name'] === 'Production';
    });
});

it('records a webhooks list request', function () {
    $fake = new ClientFake([
        WebhookEndpointListResponse::fake(),
    ]);

    $fake->webhooks()->list([
        'limit' => 10,
    ]);

    $fake->assertSent(Webhooks::class, function ($method, $parameters): bool {
        return $method === 'list' &&
            $parameters['limit'] === 10;
    });
});

it('records a webhooks retrieve request', function () {
    $fake = new ClientFake([
        WebhookEndpointResponse::fake(),
    ]);

    $fake->webhooks()->retrieve('whe_abc123');

    $fake->assertSent(Webhooks::class, function ($method, $id): bool {
        return $method === 'retrieve' &&
            $id === 'whe_abc123';
    });
});

it('records a webhooks update request', function () {
    $fake = new ClientFake([
        WebhookEndpointResponse::fake(),
    ]);

    $fake->webhooks()->update('whe_abc123', [
        'name' => 'Staging',
    ]);

    $fake->assertSent(Webhooks::class, function ($method, $id, $parameters): bool {
        return $method === 'update' &&
            $id === 'whe_abc123' &&
            $parameters['name'] === 'Staging';
    });
});

it('records a webhooks delete request', function () {
    $fake = new ClientFake([
        WebhookEndpointDeleteResponse::fake(),
    ]);

    $fake->webhooks()->delete('whe_abc123');

    $fake->assertSent(Webhooks::class, function ($method, $id): bool {
        return $method === 'delete' &&
            $id === 'whe_abc123';
    });
});

it('records a webhooks rotate secret request', function () {
    $fake = new ClientFake([
        WebhookEndpointWithSecretResponse::fake(),
    ]);

    $fake->webhooks()->rotateSecret('whe_abc123', [
        'keep_old_secret_active_for_24_hours' => true,
    ]);

    $fake->assertSent(Webhooks::class, function ($method, $id, $parameters): bool {
        return $method === 'rotateSecret' &&
            $id === 'whe_abc123' &&
            $parameters['keep_old_secret_active_for_24_hours'] === true;
    });
});

it('records a webhooks test request', function () {
    $fake = new ClientFake([
        WebhookEndpointTestResponse::fake(),
    ]);

    $fake->webhooks()->test('whe_abc123', [
        'event_type' => 'response.completed',
    ]);

    $fake->assertSent(Webhooks::class, function ($method, $id, $parameters): bool {
        return $method === 'test' &&
            $id === 'whe_abc123' &&
            $parameters['event_type'] === 'response.completed';
    });
});
