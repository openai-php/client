<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\Sessions\Streaming;

final class ContentPartFixture
{
    public const ATTRIBUTES = [
        'type' => 'agent.session.turn.content_part.done',
        'event_id' => 'evt_022',
        'session_id' => 'sess_abc123',
        'turn_id' => 'turn_abc123',
        'item_id' => 'msg_abc123',
        'output_index' => 1,
        'content_index' => 0,
        'part' => [
            'type' => 'output_text',
            'text' => 'Paid',
        ],
    ];
}
