<?php

declare(strict_types=1);

namespace OpenAI\Responses\Usage;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type UsageAudioTranscriptionsResultType array{object: 'organization.usage.audio_transcriptions.result', seconds: int, video_seconds?: int|null, num_model_requests: int, project_id?: string|null, user_id?: string|null, api_key_id?: string|null, model?: string|null}
 *
 * @implements ResponseContract<UsageAudioTranscriptionsResultType>
 */
final class UsageAudioTranscriptionsResult implements ResponseContract
{
    /** @use ArrayAccessible<UsageAudioTranscriptionsResultType> */
    use ArrayAccessible;

    /**
     * @param  'organization.usage.audio_transcriptions.result'  $object
     */
    private function __construct(
        public readonly string $object,
        public readonly int $seconds,
        public readonly ?int $videoSeconds,
        public readonly int $numModelRequests,
        public readonly ?string $projectId,
        public readonly ?string $userId,
        public readonly ?string $apiKeyId,
        public readonly ?string $model,
    ) {}

    /**
     * @param  UsageAudioTranscriptionsResultType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            object: $attributes['object'],
            seconds: $attributes['seconds'],
            videoSeconds: $attributes['video_seconds'] ?? null,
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
            'seconds' => $this->seconds,
            'video_seconds' => $this->videoSeconds,
            'num_model_requests' => $this->numModelRequests,
            'project_id' => $this->projectId,
            'user_id' => $this->userId,
            'api_key_id' => $this->apiKeyId,
            'model' => $this->model,
        ];
    }
}
