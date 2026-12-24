<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\Sessions\Objects;

final class TurnFixture
{
    public const ATTRIBUTES = [
        'id' => 'turn_abc123',
        'object' => 'agent.session.turn',
        'agent_id' => 'agent_abc123',
        'session_id' => 'sess_abc123',
        'subagent_id' => null,
        'status' => 'completed',
        'created_at' => 1792606459,
        'started_at' => 1792606460,
        'completed_at' => 1792606461,
        'error' => null,
        'usage' => [
            'input_tokens' => 7372,
            'input_tokens_details' => [
                'cached_tokens' => 0,
            ],
            'output_tokens' => 5,
            'output_tokens_details' => [
                'reasoning_tokens' => 0,
            ],
            'total_tokens' => 7377,
        ],
        'prompt_cache_options' => null,
    ];
}
