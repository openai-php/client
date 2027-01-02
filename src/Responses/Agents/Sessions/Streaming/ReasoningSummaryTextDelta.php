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
 * Emitted when a delta is added to a reasoning summary text.
 *
 * @phpstan-type ReasoningSummaryTextDeltaType array{type: string, event_id: string, session_id: string, turn_id: string|null, item_id: string, output_index: int, summary_index: int, delta: string, obfuscation?: string}
 *
 * @implements ResponseContract<ReasoningSummaryTextDeltaType>
 */
final readonly class ReasoningSummaryTextDelta implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<ReasoningSummaryTextDeltaType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    private function __construct(
        public string $type,
        public string $eventId,
        public string $sessionId,
        public ?string $turnId,
        public string $itemId,
        public int $outputIndex,
        public int $summaryIndex,
        public string $delta,
        public ?string $obfuscation,
        private MetaInformation $meta,
    ) {}

    /**
     * @param  ReasoningSummaryTextDeltaType  $attributes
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
            delta: $attributes['delta'],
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
            'delta' => $this->delta,
        ];

        if ($this->obfuscation !== null) {
            $attributes['obfuscation'] = $this->obfuscation;
        }

        return $attributes;
    }
}
