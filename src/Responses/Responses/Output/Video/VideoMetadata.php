<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output\Video;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type VideoMetadataType array{duration_seconds: float|int, width: int, height: int, source_fps?: float|int, has_audio: bool}
 *
 * @implements ResponseContract<VideoMetadataType>
 */
final class VideoMetadata implements ResponseContract
{
    /**
     * @use ArrayAccessible<VideoMetadataType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly float $durationSeconds,
        public readonly int $width,
        public readonly int $height,
        public readonly ?float $sourceFps,
        public readonly bool $hasAudio,
    ) {}

    /**
     * @param  VideoMetadataType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            durationSeconds: $attributes['duration_seconds'],
            width: $attributes['width'],
            height: $attributes['height'],
            sourceFps: $attributes['source_fps'] ?? null,
            hasAudio: $attributes['has_audio'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'duration_seconds' => $this->durationSeconds,
            'width' => $this->width,
            'height' => $this->height,
            'has_audio' => $this->hasAudio,
        ];

        if ($this->sourceFps !== null) {
            $data['source_fps'] = $this->sourceFps;
        }

        return $data;
    }
}
