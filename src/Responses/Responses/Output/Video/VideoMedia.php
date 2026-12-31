<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output\Video;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type VideoFrameType from VideoFrame
 * @phpstan-import-type VideoAudioType from VideoAudio
 *
 * @phpstan-type VideoMediaType array{frames?: array<int, VideoFrameType>, audio?: VideoAudioType}
 *
 * @implements ResponseContract<VideoMediaType>
 */
final class VideoMedia implements ResponseContract
{
    /**
     * @use ArrayAccessible<VideoMediaType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  array<int, VideoFrame>|null  $frames
     */
    private function __construct(
        public readonly ?array $frames,
        public readonly ?VideoAudio $audio,
    ) {}

    /**
     * @param  VideoMediaType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            frames: isset($attributes['frames']) ? array_map(fn (array $frame): VideoFrame => VideoFrame::from($frame), $attributes['frames']) : null,
            audio: isset($attributes['audio']) ? VideoAudio::from($attributes['audio']) : null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->frames !== null) {
            $data['frames'] = array_map(fn (VideoFrame $frame): array => $frame->toArray(), $this->frames);
        }

        if ($this->audio instanceof VideoAudio) {
            $data['audio'] = $this->audio->toArray();
        }

        return $data;
    }
}
