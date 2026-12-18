<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\Sessions\Streaming;

final class CommandExecutionOutputDeltaFixture
{
    public const ATTRIBUTES = [
        'type' => 'agent.output.command_execution_output.delta',
        'event_id' => 'evt_014',
        'session_id' => 'sess_abc123',
        'turn_id' => 'turn_abc123',
        'item_id' => 'cmd_abc123',
        'output_index' => 0,
        'delta' => 'total: 42.00
',
    ];
}
