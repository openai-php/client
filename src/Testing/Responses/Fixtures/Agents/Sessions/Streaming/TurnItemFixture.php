<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\Sessions\Streaming;

final class TurnItemFixture
{
    public const ATTRIBUTES = [
        'type' => 'agent.session.turn.item.done',
        'event_id' => 'evt_013',
        'session_id' => 'sess_abc123',
        'turn_id' => 'turn_abc123',
        'output_index' => 0,
        'item' => [
            'id' => 'rs_abc123',
            'type' => 'reasoning',
            'summary' => [
                [
                    'type' => 'summary_text',
                    'text' => 'Reading the invoice.',
                ],
            ],
        ],
    ];
}
