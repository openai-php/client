<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output\Video;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type VideoCropType array{width: int, height: int, x: int, y: int}
 *
 * @implements ResponseContract<VideoCropType>
 */
final class VideoCrop implements ResponseContract
{
    /**
     * @use ArrayAccessible<VideoCropType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly int $width,
        public readonly int $height,
        public readonly int $x,
        public readonly int $y,
    ) {}

    /**
     * @param  VideoCropType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            width: $attributes['width'],
            height: $attributes['height'],
            x: $attributes['x'],
            y: $attributes['y'],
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
            'x' => $this->x,
            'y' => $this->y,
        ];
    }
}
