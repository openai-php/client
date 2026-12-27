<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type CacheWriteTokensDetailsType from CreateResponseUsageCacheWriteTokensDetails
 *
 * @phpstan-type InputTokenDetailsType array{cached_tokens: int, cache_write_tokens?: int, cache_write_tokens_details?: CacheWriteTokensDetailsType}
 *
 * @implements ResponseContract<InputTokenDetailsType>
 */
final class CreateResponseUsageInputTokenDetails implements ResponseContract
{
    /**
     * @use ArrayAccessible<InputTokenDetailsType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly int $cachedTokens,
        public readonly ?int $cacheWriteTokens = null,
        public readonly ?CreateResponseUsageCacheWriteTokensDetails $cacheWriteTokensDetails = null,
    ) {}

    /**
     * @param  InputTokenDetailsType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            cachedTokens: $attributes['cached_tokens'],
            cacheWriteTokens: $attributes['cache_write_tokens'] ?? null,
            cacheWriteTokensDetails: isset($attributes['cache_write_tokens_details'])
                ? CreateResponseUsageCacheWriteTokensDetails::from($attributes['cache_write_tokens_details'])
                : null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'cached_tokens' => $this->cachedTokens,
        ];

        if ($this->cacheWriteTokens !== null) {
            $data['cache_write_tokens'] = $this->cacheWriteTokens;
        }

        if ($this->cacheWriteTokensDetails instanceof CreateResponseUsageCacheWriteTokensDetails) {
            $data['cache_write_tokens_details'] = $this->cacheWriteTokensDetails->toArray();
        }

        return $data;
    }
}
