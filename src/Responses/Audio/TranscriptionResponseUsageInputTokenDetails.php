<?php

declare(strict_types=1);

namespace OpenAI\Responses\Audio;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type TranscriptionResponseUsageInputTokenDetailsType array{text_tokens?: int, audio_tokens?: int}
 *
 * @implements ResponseContract<TranscriptionResponseUsageInputTokenDetailsType>
 */
final class TranscriptionResponseUsageInputTokenDetails implements ResponseContract
{
    /**
     * @use ArrayAccessible<TranscriptionResponseUsageInputTokenDetailsType>
     */
    use ArrayAccessible;

    private function __construct(
        public readonly ?int $textTokens,
        public readonly ?int $audioTokens,
    ) {}

    /**
     * Acts as static factory, and returns a new Response instance.
     *
     * @param  TranscriptionResponseUsageInputTokenDetailsType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            textTokens: $attributes['text_tokens'] ?? null,
            audioTokens: $attributes['audio_tokens'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return array_filter([
            'text_tokens' => $this->textTokens,
            'audio_tokens' => $this->audioTokens,
        ], fn (mixed $value): bool => ! is_null($value));
    }
}
