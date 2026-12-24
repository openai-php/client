<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\Sessions\Streaming;

final class ReasoningSummaryPartFixture
{
    public const ATTRIBUTES = [
        'type' => 'agent.session.turn.reasoning_summary_part.done',
        'event_id' => 'evt_012',
        'session_id' => 'sess_abc123',
        'turn_id' => 'turn_abc123',
        'item_id' => 'rs_abc123',
        'output_index' => 0,
        'summary_index' => 0,
        'part' => [
            'type' => 'summary_text',
            'text' => 'Reading the invoice.',
        ],
        'status' => null,
    ];
}
