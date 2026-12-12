<?php

declare(strict_types=1);

namespace OpenAI\Responses\Usage;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type UsageFileSearchCallsResultType array{object: 'organization.usage.file_searches.result', num_requests: int, project_id?: string|null, user_id?: string|null, api_key_id?: string|null, vector_store_id?: string|null}
 *
 * @implements ResponseContract<UsageFileSearchCallsResultType>
 */
final class UsageFileSearchCallsResult implements ResponseContract
{
    /** @use ArrayAccessible<UsageFileSearchCallsResultType> */
    use ArrayAccessible;

    /**
     * @param  'organization.usage.file_searches.result'  $object
     */
    private function __construct(
        public readonly string $object,
        public readonly int $numRequests,
        public readonly ?string $projectId,
        public readonly ?string $userId,
        public readonly ?string $apiKeyId,
        public readonly ?string $vectorStoreId,
    ) {}

    /**
     * @param  UsageFileSearchCallsResultType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            object: $attributes['object'],
            numRequests: $attributes['num_requests'],
            projectId: $attributes['project_id'] ?? null,
            userId: $attributes['user_id'] ?? null,
            apiKeyId: $attributes['api_key_id'] ?? null,
            vectorStoreId: $attributes['vector_store_id'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'object' => $this->object,
            'num_requests' => $this->numRequests,
            'project_id' => $this->projectId,
            'user_id' => $this->userId,
            'api_key_id' => $this->apiKeyId,
            'vector_store_id' => $this->vectorStoreId,
        ];
    }
}
