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
 * @phpstan-type CodeInterpreterCodeDoneType array{type: string, code: string, item_id: string, output_index: int, sequence_number?: int}
 *
 * @implements ResponseContract<CodeInterpreterCodeDoneType>
 */
final class CodeInterpreterCodeDone implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<CodeInterpreterCodeDoneType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    private function __construct(
        public readonly string $type,
        public readonly string $code,
        public readonly string $itemId,
        public readonly int $outputIndex,
        public readonly ?int $sequenceNumber,
        private readonly MetaInformation $meta,
    ) {}

    /**
     * @param  CodeInterpreterCodeDoneType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            type: $attributes['type'],
            code: $attributes['code'],
            itemId: $attributes['item_id'],
            outputIndex: $attributes['output_index'],
            sequenceNumber: $attributes['sequence_number'] ?? null,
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
            'code' => $this->code,
            'item_id' => $this->itemId,
            'output_index' => $this->outputIndex,
        ];

        if ($this->sequenceNumber !== null) {
            $attributes['sequence_number'] = $this->sequenceNumber;
        }

        return $attributes;
    }
}
