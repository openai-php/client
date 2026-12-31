<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type ToolUsageImageGenType from CreateResponseToolUsageImageGen
 * @phpstan-import-type ToolUsageWebSearchType from CreateResponseToolUsageWebSearch
 *
 * @phpstan-type ToolUsageType array{image_gen: ToolUsageImageGenType, web_search: ToolUsageWebSearchType}
 *
 * @implements ResponseContract<ToolUsageType>
 */
final class CreateResponseToolUsage implements ResponseContract
{
    /**
     * @use ArrayAccessible<ToolUsageType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly CreateResponseToolUsageImageGen $imageGen,
        public readonly CreateResponseToolUsageWebSearch $webSearch,
    ) {}

    /**
     * @param  ToolUsageType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            imageGen: CreateResponseToolUsageImageGen::from($attributes['image_gen']),
            webSearch: CreateResponseToolUsageWebSearch::from($attributes['web_search']),
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'image_gen' => $this->imageGen->toArray(),
            'web_search' => $this->webSearch->toArray(),
        ];
    }
}
