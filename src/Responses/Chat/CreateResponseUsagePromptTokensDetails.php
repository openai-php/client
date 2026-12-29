<?php

declare(strict_types=1);

namespace OpenAI\Responses\Chat;

final readonly class CreateResponseUsagePromptTokensDetails
{
    private function __construct(
        public ?int $audioTokens,
        public int $cachedTokens,
        public ?int $cacheWriteTokens = null,
        public ?int $textTokens = null,
        public ?int $imageTokens = null,
    ) {}

    /**
     * @param  array{audio_tokens?:int|null, cached_tokens?:int, cache_write_tokens?:int|null, text_tokens?:int, image_tokens?:int}  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            $attributes['audio_tokens'] ?? null,
            $attributes['cached_tokens'] ?? 0,
            $attributes['cache_write_tokens'] ?? null,
            $attributes['text_tokens'] ?? null,
            $attributes['image_tokens'] ?? null,
        );
    }

    /**
     * @return array{cached_tokens: int, audio_tokens?:int, cache_write_tokens?:int, text_tokens?:int, image_tokens?:int}
     */
    public function toArray(): array
    {
        $result = [
            'cached_tokens' => $this->cachedTokens,
        ];

        if (! is_null($this->audioTokens)) {
            $result['audio_tokens'] = $this->audioTokens;
        }

        if (! is_null($this->cacheWriteTokens)) {
            $result['cache_write_tokens'] = $this->cacheWriteTokens;
        }

        if (! is_null($this->textTokens)) {
            $result['text_tokens'] = $this->textTokens;
        }

        if (! is_null($this->imageTokens)) {
            $result['image_tokens'] = $this->imageTokens;
        }

        return $result;
    }
}
