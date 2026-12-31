<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type CacheWriteTokensDetailsType array{ttl_30m_tokens: int, ttl_12h_tokens: int}
 *
 * @implements ResponseContract<CacheWriteTokensDetailsType>
 */
final class CreateResponseUsageCacheWriteTokensDetails implements ResponseContract
{
    /**
     * @use ArrayAccessible<CacheWriteTokensDetailsType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly int $ttl30mTokens,
        public readonly int $ttl12hTokens,
    ) {}

    /**
     * @param  CacheWriteTokensDetailsType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            ttl30mTokens: $attributes['ttl_30m_tokens'],
            ttl12hTokens: $attributes['ttl_12h_tokens'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'ttl_30m_tokens' => $this->ttl30mTokens,
            'ttl_12h_tokens' => $this->ttl12hTokens,
        ];
    }
}
