<?php

/**
 * @return array<string, mixed>
 */
function agentSessionResource(): array
{
    return [
        'id' => 'sess_abc123',
        'object' => 'agent.session',
        'created_at' => 1792606459,
        'last_active_at' => 1792606461,
        'status' => 'idle',
        'error' => null,
        'metadata' => [
            'purpose' => 'support',
        ],
        'vault_ids' => [],
        'agent' => [
            'id' => 'agent_abc123',
            'model' => 'gpt-5.4-mini',
            'name' => null,
            'instructions' => 'Keep every reply to one word.',
            'multi_agent' => [
                'enabled' => false,
                'max_concurrent_subagents' => null,
            ],
            'reasoning' => [
                'effort' => 'low',
                'summary' => null,
            ],
            'service_tier' => 'auto',
            'text' => [
                'format' => [
                    'type' => 'text',
                ],
                'verbosity' => 'medium',
            ],
            'tools' => [],
            'compaction' => [
                'async' => false,
            ],
            'experimental' => [
                'time_awareness' => false,
            ],
        ],
        'environment' => [
            'type' => 'none',
        ],
        'required_actions' => [],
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
        'expires_after' => null,
        'spend_control' => [
            'consumed' => 0,
            'limit' => null,
        ],
        'review' => 'none',
    ];
}

/**
 * @return array<string, mixed>
 */
function agentSessionListResource(): array
{
    return [
        'object' => 'list',
        'data' => [
            agentSessionResource(),
            [
                'id' => 'sess_def456',
                'object' => 'agent.session',
                'created_at' => 1792606500,
                'last_active_at' => 1792606500,
                'status' => 'requires_action',
                'error' => null,
                'metadata' => [],
                'vault_ids' => [
                    'vault_abc123',
                ],
                'agent' => [
                    'id' => 'agent_abc123',
                    'model' => 'gpt-5.4-mini',
                    'name' => null,
                    'instructions' => 'Keep every reply to one word.',
                    'multi_agent' => [
                        'enabled' => false,
                        'max_concurrent_subagents' => null,
                    ],
                    'reasoning' => [
                        'effort' => 'low',
                        'summary' => null,
                    ],
                    'service_tier' => 'auto',
                    'text' => [
                        'format' => [
                            'type' => 'text',
                        ],
                        'verbosity' => 'medium',
                    ],
                    'tools' => [],
                ],
                'environment' => [
                    'type' => 'none',
                ],
                'required_actions' => [
                    [
                        'type' => 'function_call',
                        'call_id' => 'call_abc123',
                        'name' => 'get_invoice',
                        'arguments' => '{"number":"INV-1"}',
                        'turn_id' => 'turn_abc123',
                    ],
                ],
                'usage' => null,
                'expires_after' => null,
            ],
        ],
        'first_id' => 'sess_abc123',
        'last_id' => 'sess_def456',
        'has_more' => false,
    ];
}

/**
 * @return array<string, mixed>
 */
function agentSessionDeleteResource(): array
{
    return [
        'id' => 'sess_abc123',
        'object' => 'agent.session.deleted',
        'deleted' => true,
    ];
}

/**
 * One event of every agent session streaming event type, in a plausible order.
 *
 * @return array<int, array<string, mixed>>
 */
function agentSessionStreamEvents(): array
{
    $session = agentSessionResource();
    $usage = $session['usage'];
    $turn = fn (string $status, ?array $usage = null): array => [
        'id' => 'turn_abc123',
        'object' => 'agent.session.turn',
        'agent_id' => 'agent_abc123',
        'session_id' => 'sess_abc123',
        'subagent_id' => null,
        'status' => $status,
        'created_at' => 1792606459,
        'started_at' => $status === 'queued' ? null : 1792606460,
        'completed_at' => in_array($status, ['completed', 'failed', 'cancelled'], strict: true) ? 1792606461 : null,
        'error' => $status === 'failed' ? ['code' => 'server_error', 'message' => 'The turn failed.'] : null,
        'usage' => $usage,
        'prompt_cache_options' => null,
    ];
    $environment = fn (string $status): array => [
        'id' => 'env_abc123',
        'error' => $status === 'failed' ? ['code' => 'environment_failed', 'message' => 'The environment could not start.', 'type' => 'server_error'] : null,
        'status' => $status,
        'type' => 'openai_hosted',
    ];
    $subagent = fn (string $status): array => [
        'id' => 'subagent_abc123',
        'object' => 'agent.session.subagent',
        'session_id' => 'sess_abc123',
        'parent_agent_id' => 'agent_abc123',
        'name' => 'researcher',
        'status' => $status === 'closed' ? 'closed' : 'active',
        'instructions' => [['type' => 'output_text', 'text' => 'Find the invoice total.']],
        'opened_at' => 1792606460,
        'closed_at' => $status === 'closed' ? 1792606461 : null,
    ];
    $evaluation = fn (string $status, int $iteration = 1, ?string $verdict = null): array => [
        'id' => 'eval_abc123',
        'session_id' => 'sess_abc123',
        'outcome_id' => 'outcome_abc123',
        'turn_id' => 'turn_abc123',
        'iteration' => $iteration,
        'status' => $status,
        'usage' => $status === 'completed' ? $usage : null,
        'verdict' => $verdict,
        'feedback' => $verdict === 'needs_revision' ? 'The total misses the shipping costs.' : null,
        'error' => $status === 'failed' ? ['code' => 'server_error', 'message' => 'The evaluation failed.'] : null,
    ];
    $message = fn (string $status, string $text): array => ['id' => 'msg_abc123', 'type' => 'message', 'role' => 'assistant', 'status' => $status, 'content' => [['type' => 'output_text', 'text' => $text]]];
    $inTurn = ['session_id' => 'sess_abc123', 'turn_id' => 'turn_abc123'];
    $text = [...$inTurn, 'item_id' => 'msg_abc123', 'output_index' => 1, 'content_index' => 0];
    $summary = [...$inTurn, 'item_id' => 'rs_abc123', 'output_index' => 0, 'summary_index' => 0];
    $withoutTurn = ['session_id' => 'sess_abc123', 'turn_id' => null];

    $events = [
        ['type' => 'agent.session.created', 'session' => [...$session, 'status' => 'in_progress']],
        ['type' => 'agent.session.in_progress', 'session' => [...$session, 'status' => 'in_progress']],
        ['type' => 'agent.session.environment.pending', ...$withoutTurn, 'environment' => $environment('pending')],
        ['type' => 'agent.session.environment.ready', ...$withoutTurn, 'environment' => $environment('ready')],
        ['type' => 'agent.session.environment.connected', ...$withoutTurn, 'environment' => $environment('connected')],
        ['type' => 'agent.session.turn.created', ...$inTurn, 'turn' => $turn('queued')],
        ['type' => 'agent.session.turn.in_progress', ...$inTurn, 'turn' => $turn('in_progress')],
        ['type' => 'agent.session.turn.item.added', ...$inTurn, 'output_index' => 0, 'item' => ['id' => 'rs_abc123', 'type' => 'reasoning', 'summary' => []]],
        ['type' => 'agent.session.turn.reasoning_summary_part.added', ...$summary, 'part' => ['type' => 'summary_text', 'text' => '']],
        ['type' => 'agent.session.turn.reasoning_summary_text.delta', ...$summary, 'delta' => 'Reading the invoice.'],
        ['type' => 'agent.session.turn.reasoning_summary_text.done', ...$summary, 'text' => 'Reading the invoice.'],
        ['type' => 'agent.session.turn.reasoning_summary_part.done', ...$summary, 'part' => ['type' => 'summary_text', 'text' => 'Reading the invoice.'], 'status' => null],
        ['type' => 'agent.session.turn.item.done', ...$inTurn, 'output_index' => 0, 'item' => ['id' => 'rs_abc123', 'type' => 'reasoning', 'summary' => [['type' => 'summary_text', 'text' => 'Reading the invoice.']]]],
        ['type' => 'agent.output.command_execution_output.delta', ...$inTurn, 'item_id' => 'cmd_abc123', 'output_index' => 0, 'delta' => "total: 42.00\n"],
        ['type' => 'agent.session.subagent.created', 'subagent' => $subagent('created')],
        ['type' => 'agent.session.subagent.active', 'subagent' => $subagent('active')],
        ['type' => 'agent.session.subagent.closed', 'subagent' => [...$subagent('closed'), 'usage' => $usage]],
        ['type' => 'agent.session.turn.item.added', ...$inTurn, 'output_index' => 1, 'item' => $message('in_progress', '')],
        ['type' => 'agent.session.turn.content_part.added', ...$text, 'part' => ['type' => 'output_text', 'text' => '']],
        ['type' => 'agent.session.turn.output_text.delta', ...$text, 'delta' => 'Paid', 'obfuscation' => 'a1b2c3d4e5f6'],
        ['type' => 'agent.session.turn.output_text.done', ...$text, 'text' => 'Paid'],
        ['type' => 'agent.session.turn.content_part.done', ...$text, 'part' => ['type' => 'output_text', 'text' => 'Paid']],
        ['type' => 'agent.session.turn.item.done', ...$inTurn, 'output_index' => 1, 'item' => $message('completed', 'Paid')],
        ['type' => 'agent.session.turn.completed', ...$inTurn, 'turn' => $turn('completed', $usage), 'usage' => $usage],
        ['type' => 'agent.session.turn.failed', ...$inTurn, 'turn' => $turn('failed'), 'usage' => null],
        ['type' => 'agent.session.turn.cancelled', ...$inTurn, 'turn' => $turn('cancelled'), 'usage' => null],
        ['type' => 'agent.session.requires_action', 'session' => [...$session, 'status' => 'requires_action']],
        ['type' => 'agent.session.budget_reached', 'session' => $session],
        ['type' => 'agent.session.environment.disconnected', ...$withoutTurn, 'environment' => $environment('disconnected')],
        ['type' => 'agent.session.environment.suspended', ...$withoutTurn, 'environment' => $environment('suspended')],
        ['type' => 'agent.session.environment.reset', ...$withoutTurn, 'environment_id' => 'env_abc123', 'reset_count' => 1],
        ['type' => 'agent.session.environment.expired', ...$withoutTurn, 'environment' => $environment('expired')],
        ['type' => 'agent.session.environment.failed', ...$withoutTurn, 'environment' => $environment('failed')],
        ['type' => 'agent.session.failed', 'session' => [...$session, 'status' => 'failed']],
        ['type' => 'agent.session.idle', 'session' => $session],
        ['type' => 'agent.session.expired', 'session' => [...$session, 'status' => 'expired']],
        ['type' => 'agent.session.budget_consumed_percentage', 'session_id' => 'sess_abc123', 'threshold_percentage' => 80, 'spend_control' => ['currency' => 'usd', 'limit' => 500]],
        ['type' => 'agent.session.outcome.set', 'session_id' => 'sess_abc123', 'outcome_id' => 'outcome_abc123'],
        ['type' => 'agent.session.outcome.evaluation.started', ...$inTurn, 'evaluation' => $evaluation('in_progress')],
        ['type' => 'agent.session.outcome.evaluation.heartbeat', ...$inTurn, 'evaluation' => $evaluation('in_progress')],
        ['type' => 'agent.session.outcome.evaluation.interrupted', ...$inTurn, 'evaluation' => $evaluation('interrupted')],
        ['type' => 'agent.session.outcome.evaluation.completed', ...$inTurn, 'evaluation' => $evaluation('completed', verdict: 'needs_revision')],
        ['type' => 'agent.session.outcome.evaluation.failed', ...$inTurn, 'evaluation' => $evaluation('failed', iteration: 2)],
        ['type' => 'agent.session.outcome.cleared', 'session_id' => 'sess_abc123', 'outcome_id' => 'outcome_abc123'],
    ];

    return array_map(
        fn (array $event, int $index): array => ['type' => $event['type'], 'event_id' => sprintf('evt_%03d', $index + 1), ...$event],
        $events,
        array_keys($events),
    );
}

/**
 * Encode the given events as a server-sent event stream.
 *
 * @param  array<int, array<string, mixed>>  $events
 * @return resource
 */
function agentSessionSseStream(array $events)
{
    $stream = fopen('php://memory', 'r+');

    foreach ($events as $event) {
        $name = is_string($event['type'] ?? null) ? 'event: '.$event['type']."\n" : '';

        fwrite($stream, $name.'data: '.json_encode($event, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)."\n\n");
    }

    rewind($stream);

    return $stream;
}

/**
 * @return resource
 */
function agentSessionStream()
{
    return agentSessionSseStream(agentSessionStreamEvents());
}

/**
 * @return resource
 */
function agentSessionErrorStream()
{
    return agentSessionSseStream([
        agentSessionStreamEvents()[0],
        ['type' => 'error', 'event_id' => 'evt_999', 'session_id' => 'sess_abc123', 'error' => ['code' => 'server_error', 'message' => 'The session failed.', 'param' => null, 'type' => 'server_error']],
    ]);
}
