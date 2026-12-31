<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Tool;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type VideoReadToolType array{type: 'video_read', execution: 'client'|'server'}
 *
 * @implements ResponseContract<VideoReadToolType>
 */
final class VideoReadTool implements ResponseContract
{
    /**
     * @use ArrayAccessible<VideoReadToolType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'video_read'  $type
     * @param  'client'|'server'  $execution
     */
    private function __construct(
        public readonly string $type,
        public readonly string $execution,
    ) {}

    /**
     * @param  VideoReadToolType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            execution: $attributes['execution'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'execution' => $this->execution,
        ];
    }
}
