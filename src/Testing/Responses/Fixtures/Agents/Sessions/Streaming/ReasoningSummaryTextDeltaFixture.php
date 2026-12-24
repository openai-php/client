<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\Sessions\Streaming;

final class ReasoningSummaryTextDeltaFixture
{
    public const ATTRIBUTES = [
        'type' => 'agent.session.turn.reasoning_summary_text.delta',
        'event_id' => 'evt_010',
        'session_id' => 'sess_abc123',
        'turn_id' => 'turn_abc123',
        'item_id' => 'rs_abc123',
        'output_index' => 0,
        'summary_index' => 0,
        'delta' => 'Reading the invoice.',
    ];
}
