<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output\Video;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type VideoSizeType array{width: int, height: int}
 *
 * @implements ResponseContract<VideoSizeType>
 */
final class VideoSize implements ResponseContract
{
    /**
     * @use ArrayAccessible<VideoSizeType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly int $width,
        public readonly int $height,
    ) {}

    /**
     * @param  VideoSizeType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            width: $attributes['width'],
            height: $attributes['height'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'width' => $this->width,
            'height' => $this->height,
        ];
    }
}
