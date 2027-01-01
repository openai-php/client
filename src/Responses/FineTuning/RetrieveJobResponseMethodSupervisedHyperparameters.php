<?php

declare(strict_types=1);

namespace OpenAI\Responses\FineTuning;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type RetrieveJobResponseMethodSupervisedHyperparametersType array{batch_size?: int|'auto'|null, learning_rate_multiplier?: float|'auto'|null, n_epochs?: int|'auto'|null}
 *
 * @implements ResponseContract<RetrieveJobResponseMethodSupervisedHyperparametersType>
 */
final class RetrieveJobResponseMethodSupervisedHyperparameters implements ResponseContract
{
    /** @use ArrayAccessible<RetrieveJobResponseMethodSupervisedHyperparametersType> */
    use ArrayAccessible;

    /**
     * @param  int|'auto'|null  $batchSize
     * @param  float|'auto'|null  $learningRateMultiplier
     * @param  int|'auto'|null  $nEpochs
     */
    private function __construct(
        public readonly int|string|null $batchSize,
        public readonly float|string|null $learningRateMultiplier,
        public readonly int|string|null $nEpochs,
    ) {}

    /**
     * @param  RetrieveJobResponseMethodSupervisedHyperparametersType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            $attributes['batch_size'] ?? null,
            $attributes['learning_rate_multiplier'] ?? null,
            $attributes['n_epochs'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return array_filter([
            'batch_size' => $this->batchSize,
            'learning_rate_multiplier' => $this->learningRateMultiplier,
            'n_epochs' => $this->nEpochs,
        ], static fn (mixed $value): bool => $value !== null);
    }
}
