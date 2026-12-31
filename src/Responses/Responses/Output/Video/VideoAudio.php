<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output\Video;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type VideoAudioType array{start_seconds: float|int, audio_url?: string}
 *
 * @implements ResponseContract<VideoAudioType>
 */
final class VideoAudio implements ResponseContract
{
    /**
     * @use ArrayAccessible<VideoAudioType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly float $startSeconds,
        public readonly ?string $audioUrl,
    ) {}

    /**
     * @param  VideoAudioType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            startSeconds: $attributes['start_seconds'],
            audioUrl: $attributes['audio_url'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'start_seconds' => $this->startSeconds,
        ];

        if ($this->audioUrl !== null) {
            $data['audio_url'] = $this->audioUrl;
        }

        return $data;
    }
}
