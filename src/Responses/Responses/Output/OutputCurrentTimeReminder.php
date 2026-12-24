<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type OutputCurrentTimeReminderType array{id: string, current_time: string, type: 'current_time_reminder'}
 *
 * @implements ResponseContract<OutputCurrentTimeReminderType>
 */
final class OutputCurrentTimeReminder implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutputCurrentTimeReminderType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'current_time_reminder'  $type
     */
    private function __construct(
        public readonly string $id,
        public readonly string $currentTime,
        public readonly string $type,
    ) {}

    /**
     * @param  OutputCurrentTimeReminderType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: $attributes['id'],
            currentTime: $attributes['current_time'],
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
            'current_time' => $this->currentTime,
        ];
    }
}
