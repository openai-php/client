<?php

declare(strict_types=1);

namespace OpenAI\Responses\FineTuning;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-import-type RetrieveJobResponseMethodReinforcementHyperparametersType from RetrieveJobResponseMethodReinforcementHyperparameters
 *
 * @phpstan-type RetrieveJobResponseMethodReinforcementType array{grader: array<string, mixed>, hyperparameters?: RetrieveJobResponseMethodReinforcementHyperparametersType|null}
 *
 * @implements ResponseContract<RetrieveJobResponseMethodReinforcementType>
 */
final class RetrieveJobResponseMethodReinforcement implements ResponseContract
{
    /** @use ArrayAccessible<RetrieveJobResponseMethodReinforcementType> */
    use ArrayAccessible;

    /**
     * @param  array<string, mixed>  $grader
     */
    private function __construct(
        public readonly array $grader,
        public readonly ?RetrieveJobResponseMethodReinforcementHyperparameters $hyperparameters,
    ) {}

    /**
     * @param  RetrieveJobResponseMethodReinforcementType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            $attributes['grader'],
            isset($attributes['hyperparameters']) ? RetrieveJobResponseMethodReinforcementHyperparameters::from($attributes['hyperparameters']) : null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return array_filter([
            'grader' => $this->grader,
            'hyperparameters' => $this->hyperparameters?->toArray(),
        ], static fn (mixed $value): bool => $value !== null);
    }
}
