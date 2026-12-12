<?php

declare(strict_types=1);

namespace OpenAI\Responses\FineTuning;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @implements ResponseContract<array{step?: int, train_loss?: float, train_mean_token_accuracy?: float, ...}>
 */
final class ListJobEventsResponseEventData implements ResponseContract
{
    /**
     * @use ArrayAccessible<array{step?: int, train_loss?: float, train_mean_token_accuracy?: float, ...}>
     */
    use ArrayAccessible;

    /**
     * @param  array{step?: int, train_loss?: float, train_mean_token_accuracy?: float, ...}  $data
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
     * @param  array{step?: int, train_loss?: float, train_mean_token_accuracy?: float, ...}  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            $attributes['step'] ?? null,
            $attributes['train_loss'] ?? null,
            $attributes['train_mean_token_accuracy'] ?? null,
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
