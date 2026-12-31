<?php

namespace OpenAI\Testing\Responses\Fixtures\Webhooks;

final class WebhookEndpointTestResponseFixture
{
    public const ATTRIBUTES = [
        'object' => 'webhook_endpoint.test',
        'webhook_endpoint_id' => 'whe_abc123',
        'event_type' => 'response.completed',
        'status_code' => 200,
        'success' => true,
    ];
}
