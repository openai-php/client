<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Responses\Output\Video\VideoFrameOptions;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type VideoFrameOptionsType from VideoFrameOptions
 *
 * @phpstan-type OutputVideoReadCallType array{type: 'video_read_call', id: string, call_id: string, status: 'in_progress'|'completed'|'incomplete', execution?: 'client'|'server', file_id?: string, video_id?: string, start_seconds?: float|int, end_seconds?: float|int, modalities?: array<int, 'frames'|'audio'>, frames?: VideoFrameOptionsType, compression?: float|int}
 *
 * @implements ResponseContract<OutputVideoReadCallType>
 */
final readonly class OutputVideoReadCall implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutputVideoReadCallType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'video_read_call'  $type
     * @param  'in_progress'|'completed'|'incomplete'  $status
     * @param  'client'|'server'|null  $execution
     * @param  array<int, 'frames'|'audio'>|null  $modalities
     */
    private function __construct(
        public string $type,
        public string $id,
        public string $callId,
        public string $status,
        public ?string $execution,
        public ?string $fileId,
        public ?string $videoId,
        public ?float $startSeconds,
        public ?float $endSeconds,
        public ?array $modalities,
        public ?VideoFrameOptions $frames,
        public ?float $compression,
    ) {}

    /**
     * @param  OutputVideoReadCallType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            id: $attributes['id'],
            callId: $attributes['call_id'],
            status: $attributes['status'],
            execution: $attributes['execution'] ?? null,
            fileId: $attributes['file_id'] ?? null,
            videoId: $attributes['video_id'] ?? null,
            startSeconds: $attributes['start_seconds'] ?? null,
            endSeconds: $attributes['end_seconds'] ?? null,
            modalities: $attributes['modalities'] ?? null,
            frames: isset($attributes['frames']) ? VideoFrameOptions::from($attributes['frames']) : null,
            compression: $attributes['compression'] ?? null,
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
            'status' => $this->status,
        ];

        if ($this->execution !== null) {
            $data['execution'] = $this->execution;
        }

        if ($this->fileId !== null) {
            $data['file_id'] = $this->fileId;
        }

        if ($this->videoId !== null) {
            $data['video_id'] = $this->videoId;
        }

        if ($this->startSeconds !== null) {
            $data['start_seconds'] = $this->startSeconds;
        }

        if ($this->endSeconds !== null) {
            $data['end_seconds'] = $this->endSeconds;
        }

        if ($this->modalities !== null) {
            $data['modalities'] = $this->modalities;
        }

        if ($this->frames instanceof VideoFrameOptions) {
            $data['frames'] = $this->frames->toArray();
        }

        if ($this->compression !== null) {
            $data['compression'] = $this->compression;
        }

        return $data;
    }
}
