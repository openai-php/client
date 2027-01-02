<?php

declare(strict_types=1);

namespace OpenAI\Responses\Agents\Sessions\Streaming;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Concerns\HasMetaInformation;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * Emitted when a reasoning summary part is added or completed.
 *
 * @phpstan-type ReasoningSummaryPartType array{type: string, event_id: string, session_id: string, turn_id: string|null, item_id: string, output_index: int, summary_index: int, part: array{type: string, text: string}, status?: string|null, obfuscation?: string}
 *
 * @implements ResponseContract<ReasoningSummaryPartType>
 */
final readonly class ReasoningSummaryPart implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<ReasoningSummaryPartType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    /**
     * @param  array{type: string, text: string}  $part
     */
    private function __construct(
        public string $type,
        public string $eventId,
        public string $sessionId,
        public ?string $turnId,
        public string $itemId,
        public int $outputIndex,
        public int $summaryIndex,
        public array $part,
        public ?string $status,
        private bool $hasStatus,
        public ?string $obfuscation,
        private MetaInformation $meta,
    ) {}

    /**
     * @param  ReasoningSummaryPartType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            type: $attributes['type'],
            eventId: $attributes['event_id'],
            sessionId: $attributes['session_id'],
            turnId: $attributes['turn_id'],
            itemId: $attributes['item_id'],
            outputIndex: $attributes['output_index'],
            summaryIndex: $attributes['summary_index'],
            part: $attributes['part'],
            status: $attributes['status'] ?? null,
            hasStatus: array_key_exists('status', $attributes),
            obfuscation: $attributes['obfuscation'] ?? null,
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
            'event_id' => $this->eventId,
            'session_id' => $this->sessionId,
            'turn_id' => $this->turnId,
            'item_id' => $this->itemId,
            'output_index' => $this->outputIndex,
            'summary_index' => $this->summaryIndex,
            'part' => $this->part,
        ];

        if ($this->hasStatus) {
            $attributes['status'] = $this->status;
        }

        if ($this->obfuscation !== null) {
            $attributes['obfuscation'] = $this->obfuscation;
        }

        return $attributes;
    }
}
