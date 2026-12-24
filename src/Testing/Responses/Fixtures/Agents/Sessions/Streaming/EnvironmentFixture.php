<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\Sessions\Streaming;

final class EnvironmentFixture
{
    public const ATTRIBUTES = [
        'type' => 'agent.session.environment.ready',
        'event_id' => 'evt_004',
        'session_id' => 'sess_abc123',
        'turn_id' => null,
        'environment' => [
            'id' => 'env_abc123',
            'error' => null,
            'status' => 'ready',
            'type' => 'openai_hosted',
        ],
    ];
}
