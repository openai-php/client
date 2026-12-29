<?php

use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\Webhooks\EventTypes\WebhookEventTypeListResponse;
use OpenAI\ValueObjects\Transporter\Response;

test('list', function () {
    $client = mockClient('GET', 'webhook_event_types', [], Response::from(webhookEventTypeListResource(), metaHeaders()));

    $result = $client->webhooks()->eventTypes()->list();

    expect($result)
        ->toBeInstanceOf(WebhookEventTypeListResponse::class)
        ->object->toBe('list')
        ->data->toBe(['response.completed', 'response.failed', 'batch.completed']);

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});
