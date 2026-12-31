<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type OutputVideoMetadataCallType array{type: 'video_metadata_call', id: string, call_id: string, execution: 'client'|'server', file_id?: string, video_id?: string}
 *
 * @implements ResponseContract<OutputVideoMetadataCallType>
 */
final class OutputVideoMetadataCall implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutputVideoMetadataCallType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'video_metadata_call'  $type
     * @param  'client'|'server'  $execution
     */
    private function __construct(
        public readonly string $type,
        public readonly string $id,
        public readonly string $callId,
        public readonly string $execution,
        public readonly ?string $fileId,
        public readonly ?string $videoId,
    ) {}

    /**
     * @param  OutputVideoMetadataCallType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            id: $attributes['id'],
            callId: $attributes['call_id'],
            execution: $attributes['execution'],
            fileId: $attributes['file_id'] ?? null,
            videoId: $attributes['video_id'] ?? null,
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
        ];

        if ($this->fileId !== null) {
            $data['file_id'] = $this->fileId;
        }

        if ($this->videoId !== null) {
            $data['video_id'] = $this->videoId;
        }

        return $data;
    }
}
