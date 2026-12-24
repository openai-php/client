<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Input;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type ContentInputFileType array{type: 'input_file', file_data: ?string, file_id: ?string, filename: ?string, file_url?: string, detail?: 'auto'|'low'|'high'}
 *
 * @implements ResponseContract<ContentInputFileType>
 */
final class InputMessageContentInputFile implements ResponseContract
{
    /**
     * @use ArrayAccessible<ContentInputFileType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'input_file'  $type
     * @param  'auto'|'low'|'high'|null  $detail
     */
    private function __construct(
        public readonly string $type,
        public readonly ?string $fileData,
        public readonly ?string $fileId,
        public readonly ?string $filename,
        public readonly ?string $fileUrl,
        public readonly ?string $detail,
    ) {}

    /**
     * @param  ContentInputFileType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            fileData: $attributes['file_data'] ?? null,
            fileId: $attributes['file_id'] ?? null,
            filename: $attributes['filename'] ?? null,
            fileUrl: $attributes['file_url'] ?? null,
            detail: $attributes['detail'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'type' => $this->type,
            'file_data' => $this->fileData,
            'file_id' => $this->fileId,
            'filename' => $this->filename,
        ];

        if ($this->fileUrl !== null) {
            $data['file_url'] = $this->fileUrl;
        }

        if ($this->detail !== null) {
            $data['detail'] = $this->detail;
        }

        return $data;
    }
}
