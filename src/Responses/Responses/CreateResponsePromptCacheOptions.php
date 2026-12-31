<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type PromptCacheOptionsType array{mode: string, ttl: string, comparison_response_id?: string|null}
 *
 * @implements ResponseContract<PromptCacheOptionsType>
 */
final class CreateResponsePromptCacheOptions implements ResponseContract
{
    /**
     * @use ArrayAccessible<PromptCacheOptionsType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly string $mode,
        public readonly string $ttl,
        public readonly ?string $comparisonResponseId = null,
    ) {}

    /**
     * @param  PromptCacheOptionsType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            mode: $attributes['mode'],
            ttl: $attributes['ttl'],
            comparisonResponseId: $attributes['comparison_response_id'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'mode' => $this->mode,
            'ttl' => $this->ttl,
        ];

        if ($this->comparisonResponseId !== null) {
            $data['comparison_response_id'] = $this->comparisonResponseId;
        }

        return $data;
    }
}
