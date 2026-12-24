<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\Sessions\Streaming;

final class EnvironmentResetFixture
{
    public const ATTRIBUTES = [
        'type' => 'agent.session.environment.reset',
        'event_id' => 'evt_031',
        'session_id' => 'sess_abc123',
        'turn_id' => null,
        'environment_id' => 'env_abc123',
        'reset_count' => 1,
    ];
}
