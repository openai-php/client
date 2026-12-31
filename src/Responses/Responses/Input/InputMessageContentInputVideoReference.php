<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Input;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type ContentInputVideoReferenceType array{type: 'input_video_reference', execution: 'client'|'server', file_id?: string, video_id?: string}
 *
 * @implements ResponseContract<ContentInputVideoReferenceType>
 */
final class InputMessageContentInputVideoReference implements ResponseContract
{
    /**
     * @use ArrayAccessible<ContentInputVideoReferenceType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'input_video_reference'  $type
     * @param  'client'|'server'  $execution
     */
    private function __construct(
        public readonly string $type,
        public readonly string $execution,
        public readonly ?string $fileId,
        public readonly ?string $videoId,
    ) {}

    /**
     * @param  ContentInputVideoReferenceType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            execution: $attributes['execution'],
            fileId: $attributes['file_id'] ?? null,
            videoId: $attributes['video_id'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'type' => $this->type,
            'execution' => $this->execution,
        ];

        if ($this->fileId !== null) {
            $data['file_id'] = $this->fileId;
        }

        if ($this->videoId !== null) {
            $data['video_id'] = $this->videoId;
        }

        return $data;
    }
}
