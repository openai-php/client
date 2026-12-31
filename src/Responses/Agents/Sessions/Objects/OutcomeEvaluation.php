<?php

declare(strict_types=1);

namespace OpenAI\Responses\Agents\Sessions\Objects;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Responses\CreateResponseUsage;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type UsageType from CreateResponseUsage
 *
 * @phpstan-type OutcomeEvaluationErrorType array{code: string, message: string}
 * @phpstan-type OutcomeEvaluationType array{id: string, session_id: string, outcome_id: string, turn_id: string, iteration: int, status: string, usage: UsageType|null, verdict: string|null, feedback: string|null, error: OutcomeEvaluationErrorType|null}
 *
 * @implements ResponseContract<OutcomeEvaluationType>
 */
final class OutcomeEvaluation implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutcomeEvaluationType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  OutcomeEvaluationErrorType|null  $error
     */
    private function __construct(
        public readonly string $id,
        public readonly string $sessionId,
        public readonly string $outcomeId,
        public readonly string $turnId,
        public readonly int $iteration,
        public readonly string $status,
        public readonly ?CreateResponseUsage $usage,
        public readonly ?string $verdict,
        public readonly ?string $feedback,
        public readonly ?array $error,
    ) {}

    /**
     * @param  OutcomeEvaluationType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: $attributes['id'],
            sessionId: $attributes['session_id'],
            outcomeId: $attributes['outcome_id'],
            turnId: $attributes['turn_id'],
            iteration: $attributes['iteration'],
            status: $attributes['status'],
            usage: isset($attributes['usage']) ? CreateResponseUsage::from($attributes['usage']) : null,
            verdict: $attributes['verdict'],
            feedback: $attributes['feedback'],
            error: $attributes['error'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'session_id' => $this->sessionId,
            'outcome_id' => $this->outcomeId,
            'turn_id' => $this->turnId,
            'iteration' => $this->iteration,
            'status' => $this->status,
            'usage' => $this->usage?->toArray(),
            'verdict' => $this->verdict,
            'feedback' => $this->feedback,
            'error' => $this->error,
        ];
    }
}
