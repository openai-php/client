<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Input;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type ContentInputAudioFormatType from InputMessageContentInputAudioFormat
 *
 * @phpstan-type ContentInputAudioType array{type: 'input_audio', file_id?: string, audio_url?: string, format?: ContentInputAudioFormatType}
 *
 * @implements ResponseContract<ContentInputAudioType>
 */
final class InputMessageContentInputAudio implements ResponseContract
{
    /**
     * @use ArrayAccessible<ContentInputAudioType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'input_audio'  $type
     */
    private function __construct(
        public readonly string $type,
        public readonly ?string $fileId,
        public readonly ?string $audioUrl,
        public readonly ?InputMessageContentInputAudioFormat $format,
    ) {}

    /**
     * @param  ContentInputAudioType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            fileId: $attributes['file_id'] ?? null,
            audioUrl: $attributes['audio_url'] ?? null,
            format: isset($attributes['format']) ? InputMessageContentInputAudioFormat::from($attributes['format']) : null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'type' => $this->type,
        ];

        if ($this->fileId !== null) {
            $data['file_id'] = $this->fileId;
        }

        if ($this->audioUrl !== null) {
            $data['audio_url'] = $this->audioUrl;
        }

        if ($this->format instanceof InputMessageContentInputAudioFormat) {
            $data['format'] = $this->format->toArray();
        }

        return $data;
    }
}
