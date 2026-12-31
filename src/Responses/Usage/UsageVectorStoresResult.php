<?php

declare(strict_types=1);

namespace OpenAI\Responses\Usage;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type UsageVectorStoresResultType array{object: 'organization.usage.vector_stores.result', usage_bytes: int, project_id?: string|null}
 *
 * @implements ResponseContract<UsageVectorStoresResultType>
 */
final class UsageVectorStoresResult implements ResponseContract
{
    /** @use ArrayAccessible<UsageVectorStoresResultType> */
    use ArrayAccessible;

    /**
     * @param  'organization.usage.vector_stores.result'  $object
     */
    private function __construct(
        public readonly string $object,
        public readonly int $usageBytes,
        public readonly ?string $projectId,
    ) {}

    /**
     * @param  UsageVectorStoresResultType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            object: $attributes['object'],
            usageBytes: $attributes['usage_bytes'],
            projectId: $attributes['project_id'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'object' => $this->object,
            'usage_bytes' => $this->usageBytes,
            'project_id' => $this->projectId,
        ];
    }
}
