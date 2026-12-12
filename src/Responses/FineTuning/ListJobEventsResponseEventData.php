<?php

declare(strict_types=1);

namespace OpenAI\Responses\FineTuning;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @implements ResponseContract<array<string, mixed>>
 */
final class ListJobEventsResponseEventData implements ResponseContract
{
    /**
     * @use ArrayAccessible<array<string, mixed>>
     */
    use ArrayAccessible;

    /**
     * @param  array<string, mixed>  $data
     */
    private function __construct(
        public readonly ?int $step,
        public readonly ?float $trainLoss,
        public readonly ?float $trainMeanTokenAccuracy,
        private readonly array $data,
    ) {}

    /**
     * Acts as static factory, and returns a new Response instance.
     *
     * The data depends on the type of the event and on the training method, read other values with array access.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            is_int($attributes['step'] ?? null) ? $attributes['step'] : null,
            is_numeric($attributes['train_loss'] ?? null) ? (float) $attributes['train_loss'] : null,
            is_numeric($attributes['train_mean_token_accuracy'] ?? null) ? (float) $attributes['train_mean_token_accuracy'] : null,
            $attributes,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return $this->data;
    }
}
