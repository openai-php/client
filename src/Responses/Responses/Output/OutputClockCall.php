<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type OutputClockCallType array{id: string, call_id: string, type: 'clock_call'}
 *
 * @implements ResponseContract<OutputClockCallType>
 */
final class OutputClockCall implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutputClockCallType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'clock_call'  $type
     */
    private function __construct(
        public readonly string $id,
        public readonly string $callId,
        public readonly string $type,
    ) {}

    /**
     * @param  OutputClockCallType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: $attributes['id'],
            callId: $attributes['call_id'],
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
            'call_id' => $this->callId,
        ];
    }
}
