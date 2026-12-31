<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\Sessions\Streaming;

final class OutputTextDeltaFixture
{
    public const ATTRIBUTES = [
        'type' => 'agent.session.turn.output_text.delta',
        'event_id' => 'evt_020',
        'session_id' => 'sess_abc123',
        'turn_id' => 'turn_abc123',
        'item_id' => 'msg_abc123',
        'output_index' => 1,
        'content_index' => 0,
        'delta' => 'Paid',
        'obfuscation' => 'a1b2c3d4e5f6',
    ];
}
