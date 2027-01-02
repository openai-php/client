<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type OutputClockCallOutputType array{id: string, call_id: string, output: string, type: 'clock_call_output'}
 *
 * @implements ResponseContract<OutputClockCallOutputType>
 */
final readonly class OutputClockCallOutput implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutputClockCallOutputType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'clock_call_output'  $type
     */
    private function __construct(
        public string $id,
        public string $callId,
        public string $output,
        public string $type,
    ) {}

    /**
     * @param  OutputClockCallOutputType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: $attributes['id'],
            callId: $attributes['call_id'],
            output: $attributes['output'],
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
            'output' => $this->output,
        ];
    }
}
