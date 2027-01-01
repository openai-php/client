<?php

declare(strict_types=1);

namespace OpenAI\Responses\FineTuning;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-import-type RetrieveJobResponseIntegrationWandbType from RetrieveJobResponseIntegrationWandb
 *
 * @phpstan-type RetrieveJobResponseIntegrationType array{type: 'wandb', wandb: RetrieveJobResponseIntegrationWandbType}
 *
 * @implements ResponseContract<RetrieveJobResponseIntegrationType>
 */
final class RetrieveJobResponseIntegration implements ResponseContract
{
    /** @use ArrayAccessible<RetrieveJobResponseIntegrationType> */
    use ArrayAccessible;

    /**
     * @param  'wandb'  $type
     */
    private function __construct(
        public readonly string $type,
        public readonly RetrieveJobResponseIntegrationWandb $wandb,
    ) {}

    /**
     * @param  RetrieveJobResponseIntegrationType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            $attributes['type'],
            RetrieveJobResponseIntegrationWandb::from($attributes['wandb']),
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'wandb' => $this->wandb->toArray(),
        ];
    }
}
