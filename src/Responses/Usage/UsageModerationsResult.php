<?php

declare(strict_types=1);

namespace OpenAI\Responses\Usage;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type UsageModerationsResultType array{object: 'organization.usage.moderations.result', input_tokens: int, num_model_requests: int, project_id?: string|null, user_id?: string|null, api_key_id?: string|null, model?: string|null}
 *
 * @implements ResponseContract<UsageModerationsResultType>
 */
final readonly class UsageModerationsResult implements ResponseContract
{
    /** @use ArrayAccessible<UsageModerationsResultType> */
    use ArrayAccessible;

    /**
     * @param  'organization.usage.moderations.result'  $object
     */
    private function __construct(
        public string $object,
        public int $inputTokens,
        public int $numModelRequests,
        public ?string $projectId,
        public ?string $userId,
        public ?string $apiKeyId,
        public ?string $model,
    ) {}

    /**
     * @param  UsageModerationsResultType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            object: $attributes['object'],
            inputTokens: $attributes['input_tokens'],
            numModelRequests: $attributes['num_model_requests'],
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
            'input_tokens' => $this->inputTokens,
            'num_model_requests' => $this->numModelRequests,
            'project_id' => $this->projectId,
            'user_id' => $this->userId,
            'api_key_id' => $this->apiKeyId,
            'model' => $this->model,
        ];
    }
}
