<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Responses\Output\Video\VideoMetadata;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type VideoMetadataType from VideoMetadata
 *
 * @phpstan-type OutputVideoMetadataCallOutputType array{type: 'video_metadata_call_output', id: string, call_id: string, execution: 'client'|'server', output: VideoMetadataType|string}
 *
 * @implements ResponseContract<OutputVideoMetadataCallOutputType>
 */
final readonly class OutputVideoMetadataCallOutput implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutputVideoMetadataCallOutputType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'video_metadata_call_output'  $type
     * @param  'client'|'server'  $execution
     */
    private function __construct(
        public string $type,
        public string $id,
        public string $callId,
        public string $execution,
        public VideoMetadata|string $output,
    ) {}

    /**
     * @param  OutputVideoMetadataCallOutputType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            id: $attributes['id'],
            callId: $attributes['call_id'],
            execution: $attributes['execution'],
            output: is_array($attributes['output']) ? VideoMetadata::from($attributes['output']) : $attributes['output'],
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
            'execution' => $this->execution,
            'output' => $this->output instanceof VideoMetadata ? $this->output->toArray() : $this->output,
        ];
    }
}
