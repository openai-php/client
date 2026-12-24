<?php

declare(strict_types=1);

namespace OpenAI\Responses\ContentProvenanceChecks;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type C2paResultType array{type: 'c2pa', outcome: 'detected'|'not_detected', validation_state: 'trusted'|'valid'|'invalid'|'not_present', issuer?: string|null, model?: string|null, generated_at?: string|null}
 *
 * @implements ResponseContract<C2paResultType>
 */
final class CreateResponseC2paResult implements ResponseContract
{
    /** @use ArrayAccessible<C2paResultType> */
    use ArrayAccessible;

    /**
     * @param  'c2pa'  $type
     * @param  'detected'|'not_detected'  $outcome
     * @param  'trusted'|'valid'|'invalid'|'not_present'  $validationState
     */
    private function __construct(
        public readonly string $type,
        public readonly string $outcome,
        public readonly string $validationState,
        public readonly ?string $issuer,
        public readonly ?string $model,
        public readonly ?string $generatedAt,
    ) {}

    /**
     * @param  C2paResultType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            outcome: $attributes['outcome'],
            validationState: $attributes['validation_state'],
            issuer: $attributes['issuer'] ?? null,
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
            'validation_state' => $this->validationState,
            'issuer' => $this->issuer,
            'model' => $this->model,
            'generated_at' => $this->generatedAt,
        ];
    }
}
