<?php

declare(strict_types=1);

namespace OpenAI\Responses\Usage;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type UsageImagesResultType array{object: 'organization.usage.images.result', images: int, num_model_requests: int, source?: string|null, size?: string|null, project_id?: string|null, user_id?: string|null, api_key_id?: string|null, model?: string|null}
 *
 * @implements ResponseContract<UsageImagesResultType>
 */
final class UsageImagesResult implements ResponseContract
{
    /** @use ArrayAccessible<UsageImagesResultType> */
    use ArrayAccessible;

    /**
     * @param  'organization.usage.images.result'  $object
     */
    private function __construct(
        public readonly string $object,
        public readonly int $images,
        public readonly int $numModelRequests,
        public readonly ?string $source,
        public readonly ?string $size,
        public readonly ?string $projectId,
        public readonly ?string $userId,
        public readonly ?string $apiKeyId,
        public readonly ?string $model,
    ) {}

    /**
     * @param  UsageImagesResultType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            object: $attributes['object'],
            images: $attributes['images'],
            numModelRequests: $attributes['num_model_requests'],
            source: $attributes['source'] ?? null,
            size: $attributes['size'] ?? null,
            projectId: $attributes['project_id'] ?? null,
            userId: $attributes['user_id'] ?? null,
            apiKeyId: $attributes['api_key_id'] ?? null,
            model: $attributes['model'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'object' => $this->object,
            'images' => $this->images,
            'num_model_requests' => $this->numModelRequests,
            'source' => $this->source,
            'size' => $this->size,
            'project_id' => $this->projectId,
            'user_id' => $this->userId,
            'api_key_id' => $this->apiKeyId,
            'model' => $this->model,
        ];
    }
}
