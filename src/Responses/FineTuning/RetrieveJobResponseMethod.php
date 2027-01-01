<?php

declare(strict_types=1);

namespace OpenAI\Responses\FineTuning;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-import-type RetrieveJobResponseMethodSupervisedType from RetrieveJobResponseMethodSupervised
 * @phpstan-import-type RetrieveJobResponseMethodDpoType from RetrieveJobResponseMethodDpo
 * @phpstan-import-type RetrieveJobResponseMethodReinforcementType from RetrieveJobResponseMethodReinforcement
 *
 * @phpstan-type RetrieveJobResponseMethodType array{type: 'supervised'|'dpo'|'reinforcement', supervised?: RetrieveJobResponseMethodSupervisedType|null, dpo?: RetrieveJobResponseMethodDpoType|null, reinforcement?: RetrieveJobResponseMethodReinforcementType|null}
 *
 * @implements ResponseContract<RetrieveJobResponseMethodType>
 */
final class RetrieveJobResponseMethod implements ResponseContract
{
    /** @use ArrayAccessible<RetrieveJobResponseMethodType> */
    use ArrayAccessible;

    /**
     * @param  'supervised'|'dpo'|'reinforcement'  $type
     */
    private function __construct(
        public readonly string $type,
        public readonly ?RetrieveJobResponseMethodSupervised $supervised,
        public readonly ?RetrieveJobResponseMethodDpo $dpo,
        public readonly ?RetrieveJobResponseMethodReinforcement $reinforcement,
    ) {}

    /**
     * @param  RetrieveJobResponseMethodType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            $attributes['type'],
            isset($attributes['supervised']) ? RetrieveJobResponseMethodSupervised::from($attributes['supervised']) : null,
            isset($attributes['dpo']) ? RetrieveJobResponseMethodDpo::from($attributes['dpo']) : null,
            isset($attributes['reinforcement']) ? RetrieveJobResponseMethodReinforcement::from($attributes['reinforcement']) : null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return array_filter([
            'type' => $this->type,
            'supervised' => $this->supervised?->toArray(),
            'dpo' => $this->dpo?->toArray(),
            'reinforcement' => $this->reinforcement?->toArray(),
        ], static fn (mixed $value): bool => $value !== null);
    }
}
