<?php

declare(strict_types=1);

namespace OpenAI\Responses\Decisions;

/**
 * @phpstan-type PredicateAnswerType array{type: 'predicate', name: string|null, probability: float}
 */
final readonly class PredicateAnswer
{
    private function __construct(
        public string $type,
        public ?string $name,
        public float $probability,
    ) {}

    /**
     * @param  PredicateAnswerType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            $attributes['type'],
            $attributes['name'],
            (float) $attributes['probability'],
        );
    }

    /**
     * @return PredicateAnswerType
     */
    public function toArray(): array
    {
        return [
            'type' => 'predicate',
            'name' => $this->name,
            'probability' => $this->probability,
        ];
    }
}
