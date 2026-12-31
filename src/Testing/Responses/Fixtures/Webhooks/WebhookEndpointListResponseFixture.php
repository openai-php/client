<?php

namespace OpenAI\Testing\Responses\Fixtures\Webhooks;

final class WebhookEndpointListResponseFixture
{
    public const ATTRIBUTES = [
        'object' => 'list',
        'data' => [
            WebhookEndpointResponseFixture::ATTRIBUTES,
        ],
        'first_id' => 'whe_abc123',
        'last_id' => 'whe_abc123',
        'has_more' => false,
    ];
}
