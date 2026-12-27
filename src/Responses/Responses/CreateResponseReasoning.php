<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type ReasoningType array{effort: ?string, generate_summary: ?string, summary: ?string, context?: string|null, mode?: string|null, experimental?: array{persistent?: array{deadline: string}|null}|null}
 *
 * @implements ResponseContract<ReasoningType>
 */
final class CreateResponseReasoning implements ResponseContract
{
    /**
     * @use ArrayAccessible<ReasoningType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  array{persistent?: array{deadline: string}|null}|null  $experimental
     */
    private function __construct(
        public readonly ?string $effort,
        public readonly ?string $generateSummary,
        public readonly ?string $summary,
        public readonly ?string $context,
        public readonly ?string $mode,
        public readonly ?array $experimental,
    ) {}

    /**
     * @param  ReasoningType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            effort: $attributes['effort'] ?? null,
            generateSummary: $attributes['generate_summary'] ?? null,
            summary: $attributes['summary'] ?? null,
            context: $attributes['context'] ?? null,
            mode: $attributes['mode'] ?? null,
            experimental: $attributes['experimental'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'effort' => $this->effort,
            'generate_summary' => $this->generateSummary,
            'summary' => $this->summary,
        ];

        if ($this->context !== null) {
            $data['context'] = $this->context;
        }

        if ($this->mode !== null) {
            $data['mode'] = $this->mode;
        }

        if ($this->experimental !== null) {
            $data['experimental'] = $this->experimental;
        }

        return $data;
    }
}
