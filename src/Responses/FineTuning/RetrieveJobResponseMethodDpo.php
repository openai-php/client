<?php

declare(strict_types=1);

namespace OpenAI\Responses\FineTuning;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-import-type RetrieveJobResponseMethodDpoHyperparametersType from RetrieveJobResponseMethodDpoHyperparameters
 *
 * @phpstan-type RetrieveJobResponseMethodDpoType array{hyperparameters?: RetrieveJobResponseMethodDpoHyperparametersType|null}
 *
 * @implements ResponseContract<RetrieveJobResponseMethodDpoType>
 */
final class RetrieveJobResponseMethodDpo implements ResponseContract
{
    /** @use ArrayAccessible<RetrieveJobResponseMethodDpoType> */
    use ArrayAccessible;

    private function __construct(
        public readonly ?RetrieveJobResponseMethodDpoHyperparameters $hyperparameters,
    ) {}

    /**
     * @param  RetrieveJobResponseMethodDpoType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            isset($attributes['hyperparameters']) ? RetrieveJobResponseMethodDpoHyperparameters::from($attributes['hyperparameters']) : null,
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
