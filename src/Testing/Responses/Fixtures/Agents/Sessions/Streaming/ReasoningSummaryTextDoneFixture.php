<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\Sessions\Streaming;

final class ReasoningSummaryTextDoneFixture
{
    public const ATTRIBUTES = [
        'type' => 'agent.session.turn.reasoning_summary_text.done',
        'event_id' => 'evt_011',
        'session_id' => 'sess_abc123',
        'turn_id' => 'turn_abc123',
        'item_id' => 'rs_abc123',
        'output_index' => 0,
        'summary_index' => 0,
        'text' => 'Reading the invoice.',
    ];
}
