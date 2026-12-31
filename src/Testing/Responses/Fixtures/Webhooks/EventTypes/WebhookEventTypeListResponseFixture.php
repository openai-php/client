<?php

namespace OpenAI\Testing\Responses\Fixtures\Webhooks\EventTypes;

final class WebhookEventTypeListResponseFixture
{
    public const ATTRIBUTES = [
        'object' => 'list',
        'data' => [
            'response.completed',
            'response.failed',
        ],
    ];
}
