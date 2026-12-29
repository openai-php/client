<?php

use OpenAI\Resources\WebhookEventTypes;
use OpenAI\Responses\Webhooks\EventTypes\WebhookEventTypeListResponse;
use OpenAI\Testing\ClientFake;

it('records a webhook event types list request', function () {
    $fake = new ClientFake([
        WebhookEventTypeListResponse::fake(),
    ]);

    $fake->webhooks()->eventTypes()->list();

    $fake->assertSent(WebhookEventTypes::class, function ($method): bool {
        return $method === 'list';
    });
});
