<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type PromptCacheDiagnosticsType array{type: string, reason?: string, cache_missed_tokens?: int, comparison_reusable_tokens?: int|null}
 *
 * @implements ResponseContract<PromptCacheDiagnosticsType>
 */
final class CreateResponsePromptCacheDiagnostics implements ResponseContract
{
    /**
     * @use ArrayAccessible<PromptCacheDiagnosticsType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly string $type,
        public readonly ?string $reason = null,
        public readonly ?int $cacheMissedTokens = null,
        public readonly ?int $comparisonReusableTokens = null,
    ) {}

    /**
     * @param  PromptCacheDiagnosticsType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            reason: $attributes['reason'] ?? null,
            cacheMissedTokens: $attributes['cache_missed_tokens'] ?? null,
            comparisonReusableTokens: $attributes['comparison_reusable_tokens'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'type' => $this->type,
        ];

        if ($this->reason !== null) {
            $data['reason'] = $this->reason;
        }

        if ($this->cacheMissedTokens !== null) {
            $data['cache_missed_tokens'] = $this->cacheMissedTokens;
        }

        if ($this->comparisonReusableTokens !== null) {
            $data['comparison_reusable_tokens'] = $this->comparisonReusableTokens;
        }

        return $data;
    }
}
