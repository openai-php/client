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
final class OutputVideoReadCall implements ResponseContract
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
        public readonly string $type,
        public readonly string $id,
        public readonly string $callId,
        public readonly string $status,
        public readonly ?string $execution,
        public readonly ?string $fileId,
        public readonly ?string $videoId,
        public readonly ?float $startSeconds,
        public readonly ?float $endSeconds,
        public readonly ?array $modalities,
        public readonly ?VideoFrameOptions $frames,
        public readonly ?float $compression,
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
