<?php

declare(strict_types=1);

namespace OpenAI\Responses\Agents\Objects;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type ReasoningType array{effort: string|null, summary: string|null}
 *
 * @implements ResponseContract<ReasoningType>
 */
final readonly class Reasoning implements ResponseContract
{
    /**
     * @use ArrayAccessible<ReasoningType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public ?string $effort,
        public ?string $summary,
    ) {}

    /**
     * @param  ReasoningType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            effort: $attributes['effort'],
            summary: $attributes['summary'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'effort' => $this->effort,
            'summary' => $this->summary,
        ];
    }
}
