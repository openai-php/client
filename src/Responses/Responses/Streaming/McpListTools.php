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
 * @phpstan-type McpListToolsType array{type: string, sequence_number: int, output_index?: int, item_id?: string}
 *
 * @implements ResponseContract<McpListToolsType>
 */
final class McpListTools implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<McpListToolsType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    private function __construct(
        public readonly string $type,
        public readonly int $sequenceNumber,
        public readonly ?int $outputIndex,
        public readonly ?string $itemId,
        private readonly MetaInformation $meta,
    ) {}

    /**
     * @param  McpListToolsType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            type: $attributes['type'],
            sequenceNumber: $attributes['sequence_number'],
            outputIndex: $attributes['output_index'] ?? null,
            itemId: $attributes['item_id'] ?? null,
            meta: $meta,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $attributes = [
            'type' => $this->type,
            'sequence_number' => $this->sequenceNumber,
        ];

        if ($this->outputIndex !== null) {
            $attributes['output_index'] = $this->outputIndex;
        }

        if ($this->itemId !== null) {
            $attributes['item_id'] = $this->itemId;
        }

        return $attributes;
    }
}
