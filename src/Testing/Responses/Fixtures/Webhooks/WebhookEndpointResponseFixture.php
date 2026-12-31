<?php

namespace OpenAI\Testing\Responses\Fixtures\Webhooks;

final class WebhookEndpointResponseFixture
{
    public const ATTRIBUTES = [
        'id' => 'whe_abc123',
        'object' => 'webhook_endpoint',
        'created_at' => 1760000000,
        'name' => 'Production',
        'url' => 'https://example.com/webhooks/openai',
        'event_types' => [
            'response.completed',
        ],
        'signing_secret_hint' => 'whsec_***',
        'updated_at' => 1760000000,
    ];
}
