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
 * Emitted when there is an additional text delta.
 *
 * @phpstan-type OutputTextDeltaType array{type: string, event_id: string, session_id: string, turn_id: string|null, item_id: string, output_index: int, content_index: int, delta: string, obfuscation?: string}
 *
 * @implements ResponseContract<OutputTextDeltaType>
 */
final class OutputTextDelta implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<OutputTextDeltaType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    private function __construct(
        public readonly string $type,
        public readonly string $eventId,
        public readonly string $sessionId,
        public readonly ?string $turnId,
        public readonly string $itemId,
        public readonly int $outputIndex,
        public readonly int $contentIndex,
        public readonly string $delta,
        public readonly ?string $obfuscation,
        private readonly MetaInformation $meta,
    ) {}

    /**
     * @param  OutputTextDeltaType  $attributes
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
            contentIndex: $attributes['content_index'],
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
            'content_index' => $this->contentIndex,
            'delta' => $this->delta,
        ];

        if ($this->obfuscation !== null) {
            $attributes['obfuscation'] = $this->obfuscation;
        }

        return $attributes;
    }
}
