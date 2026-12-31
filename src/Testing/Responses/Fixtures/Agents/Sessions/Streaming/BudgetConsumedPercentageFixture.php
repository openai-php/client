<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\Sessions\Streaming;

final class BudgetConsumedPercentageFixture
{
    public const ATTRIBUTES = [
        'type' => 'agent.session.budget_consumed_percentage',
        'event_id' => 'evt_037',
        'session_id' => 'sess_abc123',
        'threshold_percentage' => 80,
        'spend_control' => [
            'currency' => 'usd',
            'limit' => 500,
        ],
    ];
}
