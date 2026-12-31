<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Streaming;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Concerns\HasMetaInformation;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type ImageGenerationPartialImageType array{type: string, output_index: int, item_id: string, sequence_number: int, partial_image_index: int, partial_image_b64: string, background?: string, output_format?: string, quality?: string, size?: string}
 *
 * @implements ResponseContract<ImageGenerationPartialImageType>
 */
final class ImageGenerationPartialImage implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<ImageGenerationPartialImageType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    private function __construct(
        public readonly string $type,
        public readonly int $outputIndex,
        public readonly string $itemId,
        public readonly int $sequenceNumber,
        public readonly int $partialImageIndex,
        public readonly string $partialImageB64,
        private readonly MetaInformation $meta,
        public readonly ?string $background = null,
        public readonly ?string $outputFormat = null,
        public readonly ?string $quality = null,
        public readonly ?string $size = null,
    ) {}

    /**
     * @param  array{type: string, output_index: int, item_id: string, sequence_number: int, partial_image_index: int, partial_image_b64: string, background?: string|null, output_format?: string|null, quality?: string|null, size?: string|null}  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            type: $attributes['type'],
            outputIndex: $attributes['output_index'],
            itemId: $attributes['item_id'],
            sequenceNumber: $attributes['sequence_number'],
            partialImageIndex: $attributes['partial_image_index'],
            partialImageB64: $attributes['partial_image_b64'],
            meta: $meta,
            background: $attributes['background'] ?? null,
            outputFormat: $attributes['output_format'] ?? null,
            quality: $attributes['quality'] ?? null,
            size: $attributes['size'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $result = [
            'type' => $this->type,
            'output_index' => $this->outputIndex,
            'item_id' => $this->itemId,
            'sequence_number' => $this->sequenceNumber,
            'partial_image_index' => $this->partialImageIndex,
            'partial_image_b64' => $this->partialImageB64,
        ];

        if ($this->background !== null) {
            $result['background'] = $this->background;
        }

        if ($this->outputFormat !== null) {
            $result['output_format'] = $this->outputFormat;
        }

        if ($this->quality !== null) {
            $result['quality'] = $this->quality;
        }

        if ($this->size !== null) {
            $result['size'] = $this->size;
        }

        return $result;
    }
}
