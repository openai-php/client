<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type OutputFileSearchToolCallResultType array{attributes: array<string, string>, file_id: string, filename: string, score: float, text: string, vector_store_id?: string}
 *
 * @implements ResponseContract<OutputFileSearchToolCallResultType>
 */
final readonly class OutputFileSearchToolCallResult implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutputFileSearchToolCallResultType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  array<string, string>  $attributes
     */
    private function __construct(
        public array $attributes,
        public string $fileId,
        public string $filename,
        public float $score,
        public string $text,
        public ?string $vectorStoreId = null,
    ) {}

    /**
     * @param  OutputFileSearchToolCallResultType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            attributes: $attributes['attributes'],
            fileId: $attributes['file_id'],
            filename: $attributes['filename'],
            score: $attributes['score'],
            text: $attributes['text'],
            vectorStoreId: $attributes['vector_store_id'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'attributes' => $this->attributes,
            'file_id' => $this->fileId,
            'filename' => $this->filename,
            'score' => $this->score,
            'text' => $this->text,
        ];

        if ($this->vectorStoreId !== null) {
            $data['vector_store_id'] = $this->vectorStoreId;
        }

        return $data;
    }
}
