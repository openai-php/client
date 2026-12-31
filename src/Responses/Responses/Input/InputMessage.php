<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Input;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type ContentInputTextType from InputMessageContentInputText
 * @phpstan-import-type ContentInputImageType from InputMessageContentInputImage
 * @phpstan-import-type ContentInputFileType from InputMessageContentInputFile
 * @phpstan-import-type ContentInputAudioType from InputMessageContentInputAudio
 * @phpstan-import-type ContentInputVideoReferenceType from InputMessageContentInputVideoReference
 *
 * @phpstan-type InputMessageType array{content: array<int, ContentInputTextType|ContentInputImageType|ContentInputFileType|ContentInputAudioType|ContentInputVideoReferenceType>, id: string, role: 'user'|'system'|'developer', status: 'in_progress'|'completed'|'incomplete', type: 'message'}
 *
 * @implements ResponseContract<InputMessageType>
 */
final class InputMessage implements ResponseContract
{
    /**
     * @use ArrayAccessible<InputMessageType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  array<int, InputMessageContentInputText|InputMessageContentInputImage|InputMessageContentInputFile|InputMessageContentInputAudio|InputMessageContentInputVideoReference>  $content
     * @param  'user'|'system'|'developer'  $role
     * @param  'in_progress'|'completed'|'incomplete'  $status
     * @param  'message'  $type
     */
    private function __construct(
        public readonly array $content,
        public readonly string $id,
        public readonly string $role,
        public readonly string $status,
        public readonly string $type,
    ) {}

    /**
     * @param  InputMessageType  $attributes
     */
    public static function from(array $attributes): self
    {
        $content = array_map(
            fn (array $item): InputMessageContentInputText|InputMessageContentInputImage|InputMessageContentInputFile|InputMessageContentInputAudio|InputMessageContentInputVideoReference => match ($item['type']) {
                'input_text' => InputMessageContentInputText::from($item),
                'input_image' => InputMessageContentInputImage::from($item),
                'input_file' => InputMessageContentInputFile::from($item),
                'input_audio' => InputMessageContentInputAudio::from($item),
                'input_video_reference' => InputMessageContentInputVideoReference::from($item),
            },
            $attributes['content'],
        );

        return new self(
            content: $content,
            id: $attributes['id'],
            role: $attributes['role'],
            status: $attributes['status'],
            type: $attributes['type'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'content' => array_map(
                fn (InputMessageContentInputText|InputMessageContentInputImage|InputMessageContentInputFile|InputMessageContentInputAudio|InputMessageContentInputVideoReference $item): array => $item->toArray(),
                $this->content,
            ),
            'id' => $this->id,
            'role' => $this->role,
            'status' => $this->status,
            'type' => $this->type,
        ];
    }
}
