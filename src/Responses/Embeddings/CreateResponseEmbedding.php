<?php

declare(strict_types=1);

namespace OpenAI\Responses\Embeddings;

final readonly class CreateResponseEmbedding
{
    /**
     * @param  array<int, float>|string  $embedding
     */
    private function __construct(
        public string $object,
        public ?int $index,
        public array|string $embedding,
    ) {}

    /**
     * @param  array{object: string, index?: int, embedding: array<int, float>|string}  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            $attributes['object'],
            $attributes['index'] ?? null,
            $attributes['embedding'],
        );
    }

    /**
     * @return array{object: string, index?: int, embedding: array<int, float>|string}
     */
    public function toArray(): array
    {
        return array_filter([
            'object' => $this->object,
            'index' => $this->index,
            'embedding' => $this->embedding,
        ], fn (mixed $value): bool => ! is_null($value));
    }
}
