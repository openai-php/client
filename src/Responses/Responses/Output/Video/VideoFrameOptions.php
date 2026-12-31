<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output\Video;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type VideoSizeType from VideoSize
 * @phpstan-import-type VideoCropType from VideoCrop
 *
 * @phpstan-type VideoFrameOptionsType array{fps: float|int, size?: VideoSizeType, crop?: VideoCropType}
 *
 * @implements ResponseContract<VideoFrameOptionsType>
 */
final class VideoFrameOptions implements ResponseContract
{
    /**
     * @use ArrayAccessible<VideoFrameOptionsType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly float $fps,
        public readonly ?VideoSize $size,
        public readonly ?VideoCrop $crop,
    ) {}

    /**
     * @param  VideoFrameOptionsType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            fps: $attributes['fps'],
            size: isset($attributes['size']) ? VideoSize::from($attributes['size']) : null,
            crop: isset($attributes['crop']) ? VideoCrop::from($attributes['crop']) : null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'fps' => $this->fps,
        ];

        if ($this->size instanceof VideoSize) {
            $data['size'] = $this->size->toArray();
        }

        if ($this->crop instanceof VideoCrop) {
            $data['crop'] = $this->crop->toArray();
        }

        return $data;
    }
}
