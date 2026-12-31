<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type ToolUsageImageGenCachedTokensDetailsType array{cached_image_tokens: int, cached_text_tokens: int}
 *
 * @implements ResponseContract<ToolUsageImageGenCachedTokensDetailsType>
 */
final class CreateResponseToolUsageImageGenCachedTokensDetails implements ResponseContract
{
    /**
     * @use ArrayAccessible<ToolUsageImageGenCachedTokensDetailsType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly int $cachedImageTokens,
        public readonly int $cachedTextTokens,
    ) {}

    /**
     * @param  ToolUsageImageGenCachedTokensDetailsType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            cachedImageTokens: $attributes['cached_image_tokens'],
            cachedTextTokens: $attributes['cached_text_tokens'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'cached_image_tokens' => $this->cachedImageTokens,
            'cached_text_tokens' => $this->cachedTextTokens,
        ];
    }
}
