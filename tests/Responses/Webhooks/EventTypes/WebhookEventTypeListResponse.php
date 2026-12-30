<?php

use OpenAI\Responses\Webhooks\EventTypes\WebhookEventTypeListResponse;

test('from', function () {
    $result = WebhookEventTypeListResponse::from(webhookEventTypeListResource(), meta());

    expect($result)
        ->object->toBe('list')
        ->data->toBe(['response.completed', 'response.failed', 'batch.completed']);
});

test('as array accessible', function () {
    $result = WebhookEventTypeListResponse::from(webhookEventTypeListResource(), meta());

    expect($result['data'][0])
        ->toBe('response.completed');
});

test('to array', function () {
    $result = WebhookEventTypeListResponse::from(webhookEventTypeListResource(), meta());

    expect($result->toArray())
        ->toBe(webhookEventTypeListResource());
});

test('fake', function () {
    $response = WebhookEventTypeListResponse::fake();

    expect($response)
        ->toBeInstanceOf(WebhookEventTypeListResponse::class)
        ->data->toContain('response.completed');
});
