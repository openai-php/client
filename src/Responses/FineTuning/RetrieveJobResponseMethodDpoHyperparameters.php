<?php

declare(strict_types=1);

namespace OpenAI\Responses\FineTuning;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type RetrieveJobResponseMethodDpoHyperparametersType array{batch_size?: int|'auto'|null, beta?: float|'auto'|null, learning_rate_multiplier?: float|'auto'|null, n_epochs?: int|'auto'|null}
 *
 * @implements ResponseContract<RetrieveJobResponseMethodDpoHyperparametersType>
 */
final class RetrieveJobResponseMethodDpoHyperparameters implements ResponseContract
{
    /** @use ArrayAccessible<RetrieveJobResponseMethodDpoHyperparametersType> */
    use ArrayAccessible;

    /**
     * @param  int|'auto'|null  $batchSize
     * @param  float|'auto'|null  $beta
     * @param  float|'auto'|null  $learningRateMultiplier
     * @param  int|'auto'|null  $nEpochs
     */
    private function __construct(
        public readonly int|string|null $batchSize,
        public readonly float|string|null $beta,
        public readonly float|string|null $learningRateMultiplier,
        public readonly int|string|null $nEpochs,
    ) {}

    /**
     * @param  RetrieveJobResponseMethodDpoHyperparametersType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            $attributes['batch_size'] ?? null,
            $attributes['beta'] ?? null,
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
            'beta' => $this->beta,
            'learning_rate_multiplier' => $this->learningRateMultiplier,
            'n_epochs' => $this->nEpochs,
        ], static fn (mixed $value): bool => $value !== null);
    }
}
