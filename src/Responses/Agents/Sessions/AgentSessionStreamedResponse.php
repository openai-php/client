<?php

declare(strict_types=1);

namespace OpenAI\Responses\Agents\Sessions;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Exceptions\UnknownEventException;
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
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Responses\Concerns\FakeableForStreamedResponse;

/**
 * @phpstan-type AgentSessionStreamedResponseType array{event: string, data: array<string, mixed>}
 *
 * @implements ResponseContract<AgentSessionStreamedResponseType>
 */
final class AgentSessionStreamedResponse implements ResponseContract
{
    /**
     * @use ArrayAccessible<AgentSessionStreamedResponseType>
     */
    use ArrayAccessible;

    use FakeableForStreamedResponse;

    private function __construct(
        public readonly string $event,
        public readonly Session|Environment|EnvironmentReset|Turn|TurnItem|ContentPart|OutputTextDelta|OutputTextDone|ReasoningSummaryPart|ReasoningSummaryTextDelta|ReasoningSummaryTextDone|CommandExecutionOutputDelta|Subagent|BudgetConsumedPercentage|Outcome|OutcomeEvaluation $response,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function from(array $attributes): self
    {
        $event = $attributes['type'] ?? throw new UnknownEventException('Missing event type in agent session stream');

        if (! is_string($event)) {
            throw new UnknownEventException('Invalid event type in agent session stream');
        }

        /** @var MetaInformation $meta */
        $meta = $attributes['__meta'];
        unset($attributes['__meta'], $attributes['__event']);

        $response = match ($event) {
            'agent.session.created',
            'agent.session.in_progress',
            'agent.session.idle',
            'agent.session.requires_action',
            'agent.session.budget_reached',
            'agent.session.expired',
            'agent.session.failed' => Session::from($attributes, $meta), // @phpstan-ignore argument.type
            'agent.session.environment.pending',
            'agent.session.environment.ready',
            'agent.session.environment.connected',
            'agent.session.environment.disconnected',
            'agent.session.environment.suspended',
            'agent.session.environment.expired',
            'agent.session.environment.failed' => Environment::from($attributes, $meta), // @phpstan-ignore argument.type
            'agent.session.environment.reset' => EnvironmentReset::from($attributes, $meta), // @phpstan-ignore argument.type
            'agent.session.turn.created',
            'agent.session.turn.in_progress',
            'agent.session.turn.completed',
            'agent.session.turn.failed',
            'agent.session.turn.cancelled' => Turn::from($attributes, $meta), // @phpstan-ignore argument.type
            'agent.session.turn.item.added',
            'agent.session.turn.item.done' => TurnItem::from($attributes, $meta), // @phpstan-ignore argument.type
            'agent.session.turn.content_part.added',
            'agent.session.turn.content_part.done' => ContentPart::from($attributes, $meta), // @phpstan-ignore argument.type
            'agent.session.turn.output_text.delta' => OutputTextDelta::from($attributes, $meta), // @phpstan-ignore argument.type
            'agent.session.turn.output_text.done' => OutputTextDone::from($attributes, $meta), // @phpstan-ignore argument.type
            'agent.session.turn.reasoning_summary_part.added',
            'agent.session.turn.reasoning_summary_part.done' => ReasoningSummaryPart::from($attributes, $meta), // @phpstan-ignore argument.type
            'agent.session.turn.reasoning_summary_text.delta' => ReasoningSummaryTextDelta::from($attributes, $meta), // @phpstan-ignore argument.type
            'agent.session.turn.reasoning_summary_text.done' => ReasoningSummaryTextDone::from($attributes, $meta), // @phpstan-ignore argument.type
            'agent.output.command_execution_output.delta' => CommandExecutionOutputDelta::from($attributes, $meta), // @phpstan-ignore argument.type
            'agent.session.subagent.created',
            'agent.session.subagent.active',
            'agent.session.subagent.closed' => Subagent::from($attributes, $meta), // @phpstan-ignore argument.type
            'agent.session.budget_consumed_percentage' => BudgetConsumedPercentage::from($attributes, $meta), // @phpstan-ignore argument.type
            'agent.session.outcome.set',
            'agent.session.outcome.cleared' => Outcome::from($attributes, $meta), // @phpstan-ignore argument.type
            'agent.session.outcome.evaluation.started',
            'agent.session.outcome.evaluation.heartbeat',
            'agent.session.outcome.evaluation.completed',
            'agent.session.outcome.evaluation.failed',
            'agent.session.outcome.evaluation.interrupted' => OutcomeEvaluation::from($attributes, $meta), // @phpstan-ignore argument.type
            default => throw new UnknownEventException('Unknown agent session streaming event: '.$event),
        };

        return new self(
            event: $event,
            response: $response,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'event' => $this->event,
            'data' => $this->response->toArray(),
        ];
    }
}
