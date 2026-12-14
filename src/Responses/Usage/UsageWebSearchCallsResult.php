<?php

declare(strict_types=1);

namespace OpenAI\Responses\Usage;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type UsageWebSearchCallsResultType array{object: 'organization.usage.web_searches.result', num_model_requests: int, num_requests: int, project_id?: string|null, user_id?: string|null, api_key_id?: string|null, model?: string|null, context_level?: string|null, api_source?: string|null}
 *
 * @implements ResponseContract<UsageWebSearchCallsResultType>
 */
final class UsageWebSearchCallsResult implements ResponseContract
{
    /** @use ArrayAccessible<UsageWebSearchCallsResultType> */
    use ArrayAccessible;

    /**
     * @param  'organization.usage.web_searches.result'  $object
     */
    private function __construct(
        public readonly string $object,
        public readonly int $numModelRequests,
        public readonly int $numRequests,
        public readonly ?string $projectId,
        public readonly ?string $userId,
        public readonly ?string $apiKeyId,
        public readonly ?string $model,
        public readonly ?string $contextLevel,
        public readonly ?string $apiSource,
    ) {}

    /**
     * @param  UsageWebSearchCallsResultType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            object: $attributes['object'],
            numModelRequests: $attributes['num_model_requests'],
            numRequests: $attributes['num_requests'],
            projectId: $attributes['project_id'] ?? null,
            userId: $attributes['user_id'] ?? null,
            apiKeyId: $attributes['api_key_id'] ?? null,
            model: $attributes['model'] ?? null,
            contextLevel: $attributes['context_level'] ?? null,
            apiSource: $attributes['api_source'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'object' => $this->object,
            'num_model_requests' => $this->numModelRequests,
            'num_requests' => $this->numRequests,
            'project_id' => $this->projectId,
            'user_id' => $this->userId,
            'api_key_id' => $this->apiKeyId,
            'model' => $this->model,
            'context_level' => $this->contextLevel,
            'api_source' => $this->apiSource,
        ];
    }
}
