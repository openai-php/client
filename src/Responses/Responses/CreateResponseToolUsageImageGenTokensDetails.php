<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type ToolUsageImageGenTokensDetailsType array{image_tokens: int, text_tokens: int}
 *
 * @implements ResponseContract<ToolUsageImageGenTokensDetailsType>
 */
final class CreateResponseToolUsageImageGenTokensDetails implements ResponseContract
{
    /**
     * @use ArrayAccessible<ToolUsageImageGenTokensDetailsType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly int $imageTokens,
        public readonly int $textTokens,
    ) {}

    /**
     * @param  ToolUsageImageGenTokensDetailsType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            imageTokens: $attributes['image_tokens'],
            textTokens: $attributes['text_tokens'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'image_tokens' => $this->imageTokens,
            'text_tokens' => $this->textTokens,
        ];
    }
}
