<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\Sessions\Streaming;

use OpenAI\Testing\Responses\Fixtures\Agents\Sessions\AgentSessionResponseFixture;

final class SessionFixture
{
    public const ATTRIBUTES = [
        'type' => 'agent.session.created',
        'event_id' => 'evt_001',
        'session' => AgentSessionResponseFixture::ATTRIBUTES,
    ];
}
