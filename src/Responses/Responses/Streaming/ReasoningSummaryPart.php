<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Streaming;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Concerns\HasMetaInformation;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\Responses\Output\OutputReasoningSummary;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type ReasoningSummaryType from OutputReasoningSummary
 *
 * @phpstan-type ReasoningSummaryPartType array{type: string, item_id: string, output_index: int, part: ReasoningSummaryType, summary_index: int, sequence_number?: int}
 *
 * @implements ResponseContract<ReasoningSummaryPartType>
 */
final class ReasoningSummaryPart implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<ReasoningSummaryPartType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    private function __construct(
        public readonly string $type,
        public readonly string $itemId,
        public readonly int $outputIndex,
        public readonly OutputReasoningSummary $part,
        public readonly int $summaryIndex,
        public readonly ?int $sequenceNumber,
        private readonly MetaInformation $meta,
    ) {}

    /**
     * @param  ReasoningSummaryPartType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            type: $attributes['type'],
            itemId: $attributes['item_id'],
            outputIndex: $attributes['output_index'],
            part: OutputReasoningSummary::from($attributes['part']),
            summaryIndex: $attributes['summary_index'],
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
            'item_id' => $this->itemId,
            'output_index' => $this->outputIndex,
            'part' => $this->part->toArray(),
            'summary_index' => $this->summaryIndex,
        ];

        if ($this->sequenceNumber !== null) {
            $attributes['sequence_number'] = $this->sequenceNumber;
        }

        return $attributes;
    }
}
