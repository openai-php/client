<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type OutputReasoningDeadlineType array{id: string, deadline: string, reason: 'activated'|'turn_start'|'updated', type: 'reasoning_deadline'}
 *
 * @implements ResponseContract<OutputReasoningDeadlineType>
 */
final class OutputReasoningDeadline implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutputReasoningDeadlineType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'activated'|'turn_start'|'updated'  $reason
     * @param  'reasoning_deadline'  $type
     */
    private function __construct(
        public readonly string $id,
        public readonly string $deadline,
        public readonly string $reason,
        public readonly string $type,
    ) {}

    /**
     * @param  OutputReasoningDeadlineType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: $attributes['id'],
            deadline: $attributes['deadline'],
            reason: $attributes['reason'],
            type: $attributes['type'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'id' => $this->id,
            'deadline' => $this->deadline,
            'reason' => $this->reason,
        ];
    }
}
