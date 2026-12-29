<?php

namespace OpenAI\Testing\Responses\Fixtures\Webhooks;

final class WebhookEndpointDeleteResponseFixture
{
    public const ATTRIBUTES = [
        'id' => 'whe_abc123',
        'object' => 'webhook_endpoint.deleted',
        'deleted' => true,
    ];
}
