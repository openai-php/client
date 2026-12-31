<?php

use OpenAI\Exceptions\ErrorException;
use OpenAI\Exceptions\UnknownEventException;
use OpenAI\Responses\Agents\Sessions\AgentSessionResponse;
use OpenAI\Responses\Agents\Sessions\AgentSessionStreamedResponse;
use OpenAI\Responses\Agents\Sessions\Objects\OutcomeEvaluation as OutcomeEvaluationObject;
use OpenAI\Responses\Agents\Sessions\Objects\Subagent as SubagentObject;
use OpenAI\Responses\Agents\Sessions\Objects\Turn as TurnObject;
use OpenAI\Responses\Agents\Sessions\Streaming\BudgetConsumedPercentage;
use OpenAI\Responses\Agents\Sessions\Streaming\CommandExecutionOutputDelta;
use OpenAI\Responses\Agents\Sessions\Streaming\ContentPart;
use OpenAI\Responses\Agents\Sessions\Streaming\Environment;
use OpenAI\Responses\Agents\Sessions\Streaming\EnvironmentReset;
use OpenAI\Responses\Agents\Sessions\Streaming\Outcome;
use OpenAI\Responses\Agents\Sessions\Streaming\OutcomeEvaluation;
use OpenAI\Responses\Agents\Sessions\Streaming\OutputTextDelta;
use OpenAI\Responses\Agents\Sessions\Streaming\OutputTextDone;
use OpenAI\Responses\Agents\Sessions\Streaming\ReasoningSummaryPart;
use OpenAI\Responses\Agents\Sessions\Streaming\ReasoningSummaryTextDelta;
use OpenAI\Responses\Agents\Sessions\Streaming\ReasoningSummaryTextDone;
use OpenAI\Responses\Agents\Sessions\Streaming\Session;
use OpenAI\Responses\Agents\Sessions\Streaming\Subagent;
use OpenAI\Responses\Agents\Sessions\Streaming\Turn;
use OpenAI\Responses\Agents\Sessions\Streaming\TurnItem;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\Responses\CreateResponseUsage;

test('fake', function () {
    $response = AgentSessionStreamedResponse::fake();

    expect($response->getIterator()->current())
        ->toBeInstanceOf(AgentSessionStreamedResponse::class)
        ->event->toBe('agent.session.created')
        ->response->toBeInstanceOf(Session::class)
        ->response->session->toBeInstanceOf(AgentSessionResponse::class)
        ->response->session->id->toBe('sess_abc123');
});

test('maps every event type to its class', function () {
    $classes = array_map(
        fn (AgentSessionStreamedResponse $event): array => [$event->event, $event->response::class],
        iterator_to_array(AgentSessionStreamedResponse::fake(agentSessionStream()), preserve_keys: false),
    );

    expect($classes)->toBe([
        ['agent.session.created', Session::class],
        ['agent.session.in_progress', Session::class],
        ['agent.session.environment.pending', Environment::class],
        ['agent.session.environment.ready', Environment::class],
        ['agent.session.environment.connected', Environment::class],
        ['agent.session.turn.created', Turn::class],
        ['agent.session.turn.in_progress', Turn::class],
        ['agent.session.turn.item.added', TurnItem::class],
        ['agent.session.turn.reasoning_summary_part.added', ReasoningSummaryPart::class],
        ['agent.session.turn.reasoning_summary_text.delta', ReasoningSummaryTextDelta::class],
        ['agent.session.turn.reasoning_summary_text.done', ReasoningSummaryTextDone::class],
        ['agent.session.turn.reasoning_summary_part.done', ReasoningSummaryPart::class],
        ['agent.session.turn.item.done', TurnItem::class],
        ['agent.output.command_execution_output.delta', CommandExecutionOutputDelta::class],
        ['agent.session.subagent.created', Subagent::class],
        ['agent.session.subagent.active', Subagent::class],
        ['agent.session.subagent.closed', Subagent::class],
        ['agent.session.turn.item.added', TurnItem::class],
        ['agent.session.turn.content_part.added', ContentPart::class],
        ['agent.session.turn.output_text.delta', OutputTextDelta::class],
        ['agent.session.turn.output_text.done', OutputTextDone::class],
        ['agent.session.turn.content_part.done', ContentPart::class],
        ['agent.session.turn.item.done', TurnItem::class],
        ['agent.session.turn.completed', Turn::class],
        ['agent.session.turn.failed', Turn::class],
        ['agent.session.turn.cancelled', Turn::class],
        ['agent.session.requires_action', Session::class],
        ['agent.session.budget_reached', Session::class],
        ['agent.session.environment.disconnected', Environment::class],
        ['agent.session.environment.suspended', Environment::class],
        ['agent.session.environment.reset', EnvironmentReset::class],
        ['agent.session.environment.expired', Environment::class],
        ['agent.session.environment.failed', Environment::class],
        ['agent.session.failed', Session::class],
        ['agent.session.idle', Session::class],
        ['agent.session.expired', Session::class],
        ['agent.session.budget_consumed_percentage', BudgetConsumedPercentage::class],
        ['agent.session.outcome.set', Outcome::class],
        ['agent.session.outcome.evaluation.started', OutcomeEvaluation::class],
        ['agent.session.outcome.evaluation.heartbeat', OutcomeEvaluation::class],
        ['agent.session.outcome.evaluation.interrupted', OutcomeEvaluation::class],
        ['agent.session.outcome.evaluation.completed', OutcomeEvaluation::class],
        ['agent.session.outcome.evaluation.failed', OutcomeEvaluation::class],
        ['agent.session.outcome.cleared', Outcome::class],
    ]);
});

test('to array gives back each event as it was streamed', function () {
    $events = iterator_to_array(AgentSessionStreamedResponse::fake(agentSessionStream()), preserve_keys: false);

    foreach (agentSessionStreamEvents() as $index => $attributes) {
        expect($events[$index]->toArray())->toBe([
            'event' => $attributes['type'],
            'data' => $attributes,
        ]);
    }
});

test('reads the text deltas of a turn', function () {
    $deltas = [];

    foreach (AgentSessionStreamedResponse::fake(agentSessionStream()) as $event) {
        if ($event->response instanceof OutputTextDelta) {
            $deltas[] = $event->response;
        }
    }

    expect($deltas)->toHaveCount(1)
        ->and($deltas[0])
        ->type->toBe('agent.session.turn.output_text.delta')
        ->eventId->toBe('evt_020')
        ->sessionId->toBe('sess_abc123')
        ->turnId->toBe('turn_abc123')
        ->itemId->toBe('msg_abc123')
        ->outputIndex->toBe(1)
        ->contentIndex->toBe(0)
        ->delta->toBe('Paid')
        ->obfuscation->toBe('a1b2c3d4e5f6')
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('reads a completed turn with its usage', function () {
    $completed = null;

    foreach (AgentSessionStreamedResponse::fake(agentSessionStream()) as $event) {
        if ($event->event === 'agent.session.turn.completed') {
            $completed = $event->response;
        }
    }

    expect($completed)
        ->toBeInstanceOf(Turn::class)
        ->turnId->toBe('turn_abc123')
        ->usage->toBeInstanceOf(CreateResponseUsage::class)
        ->usage->totalTokens->toBe(7377)
        ->turn->toBeInstanceOf(TurnObject::class)
        ->turn->status->toBe('completed')
        ->turn->completedAt->toBe(1792606461)
        ->turn->usage->toBeInstanceOf(CreateResponseUsage::class)
        ->obfuscation->toBeNull();
});

test('reads a closed subagent', function () {
    $closed = null;

    foreach (AgentSessionStreamedResponse::fake(agentSessionStream()) as $event) {
        if ($event->event === 'agent.session.subagent.closed') {
            $closed = $event->response;
        }
    }

    expect($closed)
        ->toBeInstanceOf(Subagent::class)
        ->subagent->toBeInstanceOf(SubagentObject::class)
        ->subagent->id->toBe('subagent_abc123')
        ->subagent->parentAgentId->toBe('agent_abc123')
        ->subagent->status->toBe('closed')
        ->subagent->closedAt->toBe(1792606461)
        ->subagent->usage->toBeInstanceOf(CreateResponseUsage::class);
});

test('reads the verdict of an outcome evaluation', function () {
    $completed = null;

    foreach (AgentSessionStreamedResponse::fake(agentSessionStream()) as $event) {
        if ($event->event === 'agent.session.outcome.evaluation.completed') {
            $completed = $event->response;
        }
    }

    expect($completed)
        ->toBeInstanceOf(OutcomeEvaluation::class)
        ->turnId->toBe('turn_abc123')
        ->evaluation->toBeInstanceOf(OutcomeEvaluationObject::class)
        ->evaluation->outcomeId->toBe('outcome_abc123')
        ->evaluation->iteration->toBe(1)
        ->evaluation->verdict->toBe('needs_revision')
        ->evaluation->feedback->toBe('The total misses the shipping costs.')
        ->evaluation->usage->totalTokens->toBe(7377)
        ->evaluation->error->toBeNull();
});

test('throws on an error event', function () {
    $events = AgentSessionStreamedResponse::fake(agentSessionErrorStream())->getIterator();

    expect($events->current()->event)->toBe('agent.session.created');

    $events->next();
})->throws(ErrorException::class, 'The session failed.');

test('throws on an unknown event', function () {
    $stream = fopen('php://memory', 'r+');
    fwrite($stream, "data: {\"type\":\"agent.session.unknown\",\"event_id\":\"evt_001\"}\n\n");
    rewind($stream);

    AgentSessionStreamedResponse::fake($stream)->getIterator()->current();
})->throws(UnknownEventException::class, 'Unknown agent session streaming event: agent.session.unknown');

test('throws on an event without a type', function () {
    AgentSessionStreamedResponse::fake(agentSessionSseStream([['event_id' => 'evt_001']]))->getIterator()->current();
})->throws(UnknownEventException::class, 'Missing event type in agent session stream');

test('throws on an event whose type is not a string', function () {
    AgentSessionStreamedResponse::fake(agentSessionSseStream([['type' => 42, 'event_id' => 'evt_001']]))->getIterator()->current();
})->throws(UnknownEventException::class, 'Invalid event type in agent session stream');

test('reads the session of an expired session event', function () {
    $expired = null;

    foreach (AgentSessionStreamedResponse::fake(agentSessionStream()) as $event) {
        if ($event->event === 'agent.session.expired') {
            $expired = $event->response;
        }
    }

    expect($expired)
        ->toBeInstanceOf(Session::class)
        ->session->toBeInstanceOf(AgentSessionResponse::class)
        ->session->status->toBe('expired');
});

test('passes the stream meta information to every event', function () {
    foreach (AgentSessionStreamedResponse::fake(agentSessionStream()) as $event) {
        expect($event->response->meta())->toBeInstanceOf(MetaInformation::class);
    }
});

test('fakes every streamed event and object', function (string $class) {
    $fake = $class::fake();

    expect($fake)->toBeInstanceOf($class)
        ->and($fake->toArray())->toBe((str_replace('OpenAI\\Responses\\', 'OpenAI\\Testing\\Responses\\Fixtures\\', $class).'Fixture')::ATTRIBUTES);
})->with([
    Session::class,
    Environment::class,
    EnvironmentReset::class,
    CommandExecutionOutputDelta::class,
    Turn::class,
    TurnItem::class,
    ContentPart::class,
    OutputTextDelta::class,
    OutputTextDone::class,
    ReasoningSummaryPart::class,
    ReasoningSummaryTextDelta::class,
    ReasoningSummaryTextDone::class,
    Subagent::class,
    BudgetConsumedPercentage::class,
    Outcome::class,
    OutcomeEvaluation::class,
    OutcomeEvaluationObject::class,
    TurnObject::class,
    SubagentObject::class,
]);

test('keeps the prompt cache options of a turn as sent', function (array $sent) {
    $attributes = TurnObject::fake()->toArray();
    unset($attributes['prompt_cache_options']);
    $attributes = [...$attributes, ...$sent];

    expect(TurnObject::from($attributes)->toArray())->toBe($attributes)
        ->and(TurnObject::from($attributes)->promptCacheOptions)->toBe($sent['prompt_cache_options'] ?? null);
})->with([
    'omitted' => [[]],
    'null' => [['prompt_cache_options' => null]],
    'set' => [['prompt_cache_options' => ['ttl' => '12h']]],
]);

test('keeps the usage of a subagent as sent', function (array $sent) {
    $attributes = SubagentObject::fake()->toArray();
    unset($attributes['usage']);
    $attributes = [...$attributes, ...$sent];

    $subagent = SubagentObject::from($attributes);

    expect($subagent->toArray())->toBe($attributes)
        ->and($subagent->usage?->totalTokens)->toBe(isset($sent['usage']) ? 7377 : null);
})->with([
    'omitted' => [[]],
    'null' => [['usage' => null]],
    'set' => [['usage' => agentSessionResource()['usage']]],
]);

test('keeps the usage of a turn event as sent', function (array $sent) {
    $attributes = Turn::fake()->toArray();
    unset($attributes['usage'], $attributes['obfuscation']);
    $attributes = [...$attributes, ...$sent];

    expect(Turn::from($attributes, meta())->toArray())->toBe($attributes);
})->with([
    'omitted' => [[]],
    'null' => [['usage' => null]],
    'set' => [['usage' => agentSessionResource()['usage']]],
]);

test('keeps the status of a reasoning summary part as sent', function (array $sent) {
    $attributes = ReasoningSummaryPart::fake()->toArray();
    unset($attributes['status']);
    $attributes = [...$attributes, ...$sent];

    expect(ReasoningSummaryPart::from($attributes, meta())->toArray())->toBe($attributes);
})->with([
    'omitted' => [[]],
    'null' => [['status' => null]],
    'incomplete' => [['status' => 'incomplete']],
]);
