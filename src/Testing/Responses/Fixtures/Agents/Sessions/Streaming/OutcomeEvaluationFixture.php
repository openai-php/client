<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\Sessions\Streaming;

final class OutcomeEvaluationFixture
{
    public const ATTRIBUTES = [
        'type' => 'agent.session.outcome.evaluation.completed',
        'event_id' => 'evt_042',
        'session_id' => 'sess_abc123',
        'turn_id' => 'turn_abc123',
        'evaluation' => [
            'id' => 'eval_abc123',
            'session_id' => 'sess_abc123',
            'outcome_id' => 'outcome_abc123',
            'turn_id' => 'turn_abc123',
            'iteration' => 1,
            'status' => 'completed',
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
            'verdict' => 'needs_revision',
            'feedback' => 'The total misses the shipping costs.',
            'error' => null,
        ],
    ];
}
