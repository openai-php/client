<?php

declare(strict_types=1);

namespace OpenAI\Responses\Usage;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type UsageAudioSpeechesResultType array{object: 'organization.usage.audio_speeches.result', characters: int, num_model_requests: int, project_id?: string|null, user_id?: string|null, api_key_id?: string|null, model?: string|null}
 *
 * @implements ResponseContract<UsageAudioSpeechesResultType>
 */
final class UsageAudioSpeechesResult implements ResponseContract
{
    /** @use ArrayAccessible<UsageAudioSpeechesResultType> */
    use ArrayAccessible;

    /**
     * @param  'organization.usage.audio_speeches.result'  $object
     */
    private function __construct(
        public readonly string $object,
        public readonly int $characters,
        public readonly int $numModelRequests,
        public readonly ?string $projectId,
        public readonly ?string $userId,
        public readonly ?string $apiKeyId,
        public readonly ?string $model,
    ) {}

    /**
     * @param  UsageAudioSpeechesResultType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            object: $attributes['object'],
            characters: $attributes['characters'],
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
            'characters' => $this->characters,
            'num_model_requests' => $this->numModelRequests,
            'project_id' => $this->projectId,
            'user_id' => $this->userId,
            'api_key_id' => $this->apiKeyId,
            'model' => $this->model,
        ];
    }
}
