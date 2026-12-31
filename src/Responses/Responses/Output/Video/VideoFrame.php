<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output\Video;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type VideoFrameType array{timestamp_seconds: float|int, image_url?: string}
 *
 * @implements ResponseContract<VideoFrameType>
 */
final class VideoFrame implements ResponseContract
{
    /**
     * @use ArrayAccessible<VideoFrameType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly float $timestampSeconds,
        public readonly ?string $imageUrl,
    ) {}

    /**
     * @param  VideoFrameType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            timestampSeconds: $attributes['timestamp_seconds'],
            imageUrl: $attributes['image_url'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'timestamp_seconds' => $this->timestampSeconds,
        ];

        if ($this->imageUrl !== null) {
            $data['image_url'] = $this->imageUrl;
        }

        return $data;
    }
}
