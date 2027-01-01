<?php

declare(strict_types=1);

namespace OpenAI\Responses\FineTuning;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-import-type RetrieveJobResponseMethodSupervisedHyperparametersType from RetrieveJobResponseMethodSupervisedHyperparameters
 *
 * @phpstan-type RetrieveJobResponseMethodSupervisedType array{hyperparameters?: RetrieveJobResponseMethodSupervisedHyperparametersType|null}
 *
 * @implements ResponseContract<RetrieveJobResponseMethodSupervisedType>
 */
final class RetrieveJobResponseMethodSupervised implements ResponseContract
{
    /** @use ArrayAccessible<RetrieveJobResponseMethodSupervisedType> */
    use ArrayAccessible;

    private function __construct(
        public readonly ?RetrieveJobResponseMethodSupervisedHyperparameters $hyperparameters,
    ) {}

    /**
     * @param  RetrieveJobResponseMethodSupervisedType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            isset($attributes['hyperparameters']) ? RetrieveJobResponseMethodSupervisedHyperparameters::from($attributes['hyperparameters']) : null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return array_filter([
            'hyperparameters' => $this->hyperparameters?->toArray(),
        ], static fn (mixed $value): bool => $value !== null);
    }
}
