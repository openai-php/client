<?php

declare(strict_types=1);

namespace OpenAI\Responses\FineTuning;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type RetrieveJobResponseMethodReinforcementHyperparametersType array{batch_size?: int|'auto'|null, compute_multiplier?: float|'auto'|null, eval_interval?: int|'auto'|null, eval_samples?: int|'auto'|null, learning_rate_multiplier?: float|'auto'|null, n_epochs?: int|'auto'|null, reasoning_effort?: 'default'|'low'|'medium'|'high'|null}
 *
 * @implements ResponseContract<RetrieveJobResponseMethodReinforcementHyperparametersType>
 */
final class RetrieveJobResponseMethodReinforcementHyperparameters implements ResponseContract
{
    /** @use ArrayAccessible<RetrieveJobResponseMethodReinforcementHyperparametersType> */
    use ArrayAccessible;

    /**
     * @param  int|'auto'|null  $batchSize
     * @param  float|'auto'|null  $computeMultiplier
     * @param  int|'auto'|null  $evalInterval
     * @param  int|'auto'|null  $evalSamples
     * @param  float|'auto'|null  $learningRateMultiplier
     * @param  int|'auto'|null  $nEpochs
     * @param  'default'|'low'|'medium'|'high'|null  $reasoningEffort
     */
    private function __construct(
        public readonly int|string|null $batchSize,
        public readonly float|string|null $computeMultiplier,
        public readonly int|string|null $evalInterval,
        public readonly int|string|null $evalSamples,
        public readonly float|string|null $learningRateMultiplier,
        public readonly int|string|null $nEpochs,
        public readonly ?string $reasoningEffort,
    ) {}

    /**
     * @param  RetrieveJobResponseMethodReinforcementHyperparametersType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            $attributes['batch_size'] ?? null,
            $attributes['compute_multiplier'] ?? null,
            $attributes['eval_interval'] ?? null,
            $attributes['eval_samples'] ?? null,
            $attributes['learning_rate_multiplier'] ?? null,
            $attributes['n_epochs'] ?? null,
            $attributes['reasoning_effort'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return array_filter([
            'batch_size' => $this->batchSize,
            'compute_multiplier' => $this->computeMultiplier,
            'eval_interval' => $this->evalInterval,
            'eval_samples' => $this->evalSamples,
            'learning_rate_multiplier' => $this->learningRateMultiplier,
            'n_epochs' => $this->nEpochs,
            'reasoning_effort' => $this->reasoningEffort,
        ], static fn (mixed $value): bool => $value !== null);
    }
}
