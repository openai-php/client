<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\HistoryStores\Sessions;

use OpenAI\Testing\Responses\Fixtures\Agents\Sessions\AgentSessionResponseFixture;

final class AgentHistoryStoreSessionListResponseFixture
{
    public const ATTRIBUTES = [
        'object' => 'page',
        'data' => [
            AgentSessionResponseFixture::ATTRIBUTES,
        ],
        'has_more' => false,
        'next' => null,
    ];
}
