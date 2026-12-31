<?php

declare(strict_types=1);

namespace OpenAI\Responses\Audio;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-import-type TranscriptionResponseUsageInputTokenDetailsType from TranscriptionResponseUsageInputTokenDetails
 *
 * @phpstan-type TranscriptionResponseUsageType array{type?: string, input_tokens?: int, input_token_details?: TranscriptionResponseUsageInputTokenDetailsType, output_tokens?: int, total_tokens?: int, seconds?: float}
 *
 * @implements ResponseContract<TranscriptionResponseUsageType>
 */
final class TranscriptionResponseUsage implements ResponseContract
{
    /**
     * @use ArrayAccessible<TranscriptionResponseUsageType>
     */
    use ArrayAccessible;

    /**
     * @param  string|null  $type  'tokens' or 'duration', depending on how the model is billed
     * @param  float|null  $seconds  only for 'duration', the other fields are only for 'tokens'
     */
    private function __construct(
        public readonly ?string $type,
        public readonly ?int $inputTokens,
        public readonly ?TranscriptionResponseUsageInputTokenDetails $inputTokenDetails,
        public readonly ?int $outputTokens,
        public readonly ?int $totalTokens,
        public readonly ?float $seconds,
    ) {}

    /**
     * Acts as static factory, and returns a new Response instance.
     *
     * @param  TranscriptionResponseUsageType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'] ?? null,
            inputTokens: $attributes['input_tokens'] ?? null,
            inputTokenDetails: isset($attributes['input_token_details'])
                ? TranscriptionResponseUsageInputTokenDetails::from($attributes['input_token_details'])
                : null,
            outputTokens: $attributes['output_tokens'] ?? null,
            totalTokens: $attributes['total_tokens'] ?? null,
            seconds: $attributes['seconds'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return array_filter([
            'type' => $this->type,
            'input_tokens' => $this->inputTokens,
            'input_token_details' => $this->inputTokenDetails?->toArray(),
            'output_tokens' => $this->outputTokens,
            'total_tokens' => $this->totalTokens,
            'seconds' => $this->seconds,
        ], fn (mixed $value): bool => ! is_null($value));
    }
}
