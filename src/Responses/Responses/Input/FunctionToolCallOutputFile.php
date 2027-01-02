<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Input;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type FunctionToolCallOutputFileType array{type: 'input_file', file_data?: string, file_id?: string, file_url?: string, filename?: string, detail?: 'auto'|'low'|'high'}
 *
 * @implements ResponseContract<FunctionToolCallOutputFileType>
 */
final readonly class FunctionToolCallOutputFile implements ResponseContract
{
    /**
     * @use ArrayAccessible<FunctionToolCallOutputFileType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'input_file'  $type
     * @param  'auto'|'low'|'high'|null  $detail
     */
    private function __construct(
        public string $type,
        public ?string $fileData,
        public ?string $fileId,
        public ?string $fileUrl,
        public ?string $filename,
        public ?string $detail,
    ) {}

    /**
     * @param  FunctionToolCallOutputFileType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            fileData: $attributes['file_data'] ?? null,
            fileId: $attributes['file_id'] ?? null,
            fileUrl: $attributes['file_url'] ?? null,
            filename: $attributes['filename'] ?? null,
            detail: $attributes['detail'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return array_filter([
            'type' => $this->type,
            'file_data' => $this->fileData,
            'file_id' => $this->fileId,
            'file_url' => $this->fileUrl,
            'filename' => $this->filename,
            'detail' => $this->detail,
        ], fn (?string $value): bool => $value !== null);
    }
}
