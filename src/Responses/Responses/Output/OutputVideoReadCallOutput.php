<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Responses\Output\Video\VideoMedia;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type VideoMediaType from VideoMedia
 *
 * @phpstan-type OutputVideoReadCallOutputType array{type: 'video_read_call_output', id: string, call_id: string, execution: 'client'|'server', status: 'in_progress'|'completed'|'incomplete', output?: VideoMediaType|string}
 *
 * @implements ResponseContract<OutputVideoReadCallOutputType>
 */
final class OutputVideoReadCallOutput implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutputVideoReadCallOutputType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'video_read_call_output'  $type
     * @param  'client'|'server'  $execution
     * @param  'in_progress'|'completed'|'incomplete'  $status
     */
    private function __construct(
        public readonly string $type,
        public readonly string $id,
        public readonly string $callId,
        public readonly string $execution,
        public readonly string $status,
        public readonly VideoMedia|string|null $output,
    ) {}

    /**
     * @param  OutputVideoReadCallOutputType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            id: $attributes['id'],
            callId: $attributes['call_id'],
            execution: $attributes['execution'],
            status: $attributes['status'],
            output: is_array($attributes['output'] ?? null) ? VideoMedia::from($attributes['output']) : ($attributes['output'] ?? null),
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'type' => $this->type,
            'id' => $this->id,
            'call_id' => $this->callId,
            'execution' => $this->execution,
            'status' => $this->status,
        ];

        if ($this->output !== null) {
            $data['output'] = $this->output instanceof VideoMedia ? $this->output->toArray() : $this->output;
        }

        return $data;
    }
}
