<?php

declare(strict_types=1);

namespace OpenAI\Responses\ContentProvenanceChecks;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type SynthIdResultType array{type: 'synthid', outcome: 'detected'|'not_detected', model?: string|null, generated_at?: string|null}
 *
 * @implements ResponseContract<SynthIdResultType>
 */
final class CreateResponseSynthIdResult implements ResponseContract
{
    /** @use ArrayAccessible<SynthIdResultType> */
    use ArrayAccessible;

    /**
     * @param  'synthid'  $type
     * @param  'detected'|'not_detected'  $outcome
     */
    private function __construct(
        public readonly string $type,
        public readonly string $outcome,
        public readonly ?string $model,
        public readonly ?string $generatedAt,
    ) {}

    /**
     * @param  SynthIdResultType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            outcome: $attributes['outcome'],
            model: $attributes['model'] ?? null,
            generatedAt: $attributes['generated_at'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'outcome' => $this->outcome,
            'model' => $this->model,
            'generated_at' => $this->generatedAt,
        ];
    }
}
