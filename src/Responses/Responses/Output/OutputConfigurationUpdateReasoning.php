<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-import-type OutputConfigurationUpdateReasoningExperimentalType from OutputConfigurationUpdateReasoningExperimental
 *
 * @phpstan-type OutputConfigurationUpdateReasoningType array{effort?: 'none'|'minimal'|'low'|'medium'|'high'|'xhigh'|'max'|null, experimental?: OutputConfigurationUpdateReasoningExperimentalType|null}
 *
 * @implements ResponseContract<OutputConfigurationUpdateReasoningType>
 */
final class OutputConfigurationUpdateReasoning implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutputConfigurationUpdateReasoningType>
     */
    use ArrayAccessible;

    /**
     * @param  'none'|'minimal'|'low'|'medium'|'high'|'xhigh'|'max'|null  $effort
     */
    private function __construct(
        public readonly ?string $effort,
        public readonly ?OutputConfigurationUpdateReasoningExperimental $experimental,
    ) {}

    /**
     * @param  OutputConfigurationUpdateReasoningType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            effort: $attributes['effort'] ?? null,
            experimental: isset($attributes['experimental']) ? OutputConfigurationUpdateReasoningExperimental::from($attributes['experimental']) : null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->effort !== null) {
            $data['effort'] = $this->effort;
        }

        if ($this->experimental !== null) {
            $data['experimental'] = $this->experimental->toArray();
        }

        return $data;
    }
}
