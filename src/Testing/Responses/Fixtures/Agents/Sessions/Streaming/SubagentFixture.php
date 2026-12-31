<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\Sessions\Streaming;

final class SubagentFixture
{
    public const ATTRIBUTES = [
        'type' => 'agent.session.subagent.closed',
        'event_id' => 'evt_017',
        'subagent' => [
            'id' => 'subagent_abc123',
            'object' => 'agent.session.subagent',
            'session_id' => 'sess_abc123',
            'parent_agent_id' => 'agent_abc123',
            'name' => 'researcher',
            'status' => 'closed',
            'instructions' => [
                [
                    'type' => 'output_text',
                    'text' => 'Find the invoice total.',
                ],
            ],
            'opened_at' => 1792606460,
            'closed_at' => 1792606461,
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
        ],
    ];
}
