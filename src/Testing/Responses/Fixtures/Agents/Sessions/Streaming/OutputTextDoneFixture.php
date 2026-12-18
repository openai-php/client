<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\Sessions\Streaming;

final class OutputTextDoneFixture
{
    public const ATTRIBUTES = [
        'type' => 'agent.session.turn.output_text.done',
        'event_id' => 'evt_021',
        'session_id' => 'sess_abc123',
        'turn_id' => 'turn_abc123',
        'item_id' => 'msg_abc123',
        'output_index' => 1,
        'content_index' => 0,
        'text' => 'Paid',
    ];
}
