<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type OutputConfigurationUpdateReasoningPersistentType array{deadline: '24h'}
 *
 * @implements ResponseContract<OutputConfigurationUpdateReasoningPersistentType>
 */
final readonly class OutputConfigurationUpdateReasoningPersistent implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutputConfigurationUpdateReasoningPersistentType>
     */
    use ArrayAccessible;

    /**
     * @param  '24h'  $deadline
     */
    private function __construct(
        public string $deadline,
    ) {}

    /**
     * @param  OutputConfigurationUpdateReasoningPersistentType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            deadline: $attributes['deadline'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'deadline' => $this->deadline,
        ];
    }
}
