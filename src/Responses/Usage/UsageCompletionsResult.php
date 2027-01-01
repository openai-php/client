<?php

declare(strict_types=1);

namespace OpenAI\Responses\Usage;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type UsageCompletionsResultType array{object: 'organization.usage.completions.result', input_tokens: int, input_cached_tokens?: int|null, input_cache_write_tokens?: int|null, input_cache_write_30m_tokens?: int|null, input_cache_write_12h_tokens?: int|null, input_uncached_tokens?: int|null, output_tokens: int, input_text_tokens?: int|null, output_text_tokens?: int|null, input_cached_text_tokens?: int|null, input_audio_tokens?: int|null, input_cached_audio_tokens?: int|null, output_audio_tokens?: int|null, input_image_tokens?: int|null, input_cached_image_tokens?: int|null, output_image_tokens?: int|null, num_model_requests: int, project_id?: string|null, user_id?: string|null, api_key_id?: string|null, model?: string|null, batch?: bool|null, service_tier?: string|null, api_source?: string|null, completion_window?: string|null}
 *
 * @implements ResponseContract<UsageCompletionsResultType>
 */
final readonly class UsageCompletionsResult implements ResponseContract
{
    /** @use ArrayAccessible<UsageCompletionsResultType> */
    use ArrayAccessible;

    /**
     * @param  'organization.usage.completions.result'  $object
     */
    private function __construct(
        public string $object,
        public int $inputTokens,
        public ?int $inputCachedTokens,
        public ?int $inputCacheWriteTokens,
        public ?int $inputCacheWrite30mTokens,
        public ?int $inputCacheWrite12hTokens,
        public ?int $inputUncachedTokens,
        public int $outputTokens,
        public ?int $inputTextTokens,
        public ?int $outputTextTokens,
        public ?int $inputCachedTextTokens,
        public ?int $inputAudioTokens,
        public ?int $inputCachedAudioTokens,
        public ?int $outputAudioTokens,
        public ?int $inputImageTokens,
        public ?int $inputCachedImageTokens,
        public ?int $outputImageTokens,
        public int $numModelRequests,
        public ?string $projectId,
        public ?string $userId,
        public ?string $apiKeyId,
        public ?string $model,
        public ?bool $batch,
        public ?string $serviceTier,
        public ?string $apiSource,
        public ?string $completionWindow,
    ) {}

    /**
     * @param  UsageCompletionsResultType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            object: $attributes['object'],
            inputTokens: $attributes['input_tokens'],
            inputCachedTokens: $attributes['input_cached_tokens'] ?? null,
            inputCacheWriteTokens: $attributes['input_cache_write_tokens'] ?? null,
            inputCacheWrite30mTokens: $attributes['input_cache_write_30m_tokens'] ?? null,
            inputCacheWrite12hTokens: $attributes['input_cache_write_12h_tokens'] ?? null,
            inputUncachedTokens: $attributes['input_uncached_tokens'] ?? null,
            outputTokens: $attributes['output_tokens'],
            inputTextTokens: $attributes['input_text_tokens'] ?? null,
            outputTextTokens: $attributes['output_text_tokens'] ?? null,
            inputCachedTextTokens: $attributes['input_cached_text_tokens'] ?? null,
            inputAudioTokens: $attributes['input_audio_tokens'] ?? null,
            inputCachedAudioTokens: $attributes['input_cached_audio_tokens'] ?? null,
            outputAudioTokens: $attributes['output_audio_tokens'] ?? null,
            inputImageTokens: $attributes['input_image_tokens'] ?? null,
            inputCachedImageTokens: $attributes['input_cached_image_tokens'] ?? null,
            outputImageTokens: $attributes['output_image_tokens'] ?? null,
            numModelRequests: $attributes['num_model_requests'],
            projectId: $attributes['project_id'] ?? null,
            userId: $attributes['user_id'] ?? null,
            apiKeyId: $attributes['api_key_id'] ?? null,
            model: $attributes['model'] ?? null,
            batch: $attributes['batch'] ?? null,
            serviceTier: $attributes['service_tier'] ?? null,
            apiSource: $attributes['api_source'] ?? null,
            completionWindow: $attributes['completion_window'] ?? null,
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
            'input_cached_tokens' => $this->inputCachedTokens,
            'input_cache_write_tokens' => $this->inputCacheWriteTokens,
            'input_cache_write_30m_tokens' => $this->inputCacheWrite30mTokens,
            'input_cache_write_12h_tokens' => $this->inputCacheWrite12hTokens,
            'input_uncached_tokens' => $this->inputUncachedTokens,
            'output_tokens' => $this->outputTokens,
            'input_text_tokens' => $this->inputTextTokens,
            'output_text_tokens' => $this->outputTextTokens,
            'input_cached_text_tokens' => $this->inputCachedTextTokens,
            'input_audio_tokens' => $this->inputAudioTokens,
            'input_cached_audio_tokens' => $this->inputCachedAudioTokens,
            'output_audio_tokens' => $this->outputAudioTokens,
            'input_image_tokens' => $this->inputImageTokens,
            'input_cached_image_tokens' => $this->inputCachedImageTokens,
            'output_image_tokens' => $this->outputImageTokens,
            'num_model_requests' => $this->numModelRequests,
            'project_id' => $this->projectId,
            'user_id' => $this->userId,
            'api_key_id' => $this->apiKeyId,
            'model' => $this->model,
            'batch' => $this->batch,
            'service_tier' => $this->serviceTier,
            'api_source' => $this->apiSource,
            'completion_window' => $this->completionWindow,
        ];
    }
}
