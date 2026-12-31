<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Tool;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type WebSearchFiltersType array{allowed_domains?: array<int, string>|null, blocked_domains?: array<int, string>|null}
 *
 * @implements ResponseContract<WebSearchFiltersType>
 */
final class WebSearchFilters implements ResponseContract
{
    /**
     * @use ArrayAccessible<WebSearchFiltersType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  array<int, string>|null  $allowedDomains
     * @param  array<int, string>|null  $blockedDomains
     */
    private function __construct(
        public readonly ?array $allowedDomains,
        public readonly ?array $blockedDomains,
    ) {}

    /**
     * @param  WebSearchFiltersType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            allowedDomains: $attributes['allowed_domains'] ?? null,
            blockedDomains: $attributes['blocked_domains'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->allowedDomains !== null) {
            $data['allowed_domains'] = $this->allowedDomains;
        }

        if ($this->blockedDomains !== null) {
            $data['blocked_domains'] = $this->blockedDomains;
        }

        return $data;
    }
}
