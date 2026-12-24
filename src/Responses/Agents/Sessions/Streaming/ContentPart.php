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
 * Emitted when a content part is added to, or finished in, an output item.
 *
 * @phpstan-type ContentPartType array{type: string, event_id: string, session_id: string, turn_id: string|null, item_id: string, output_index: int, content_index: int, part: array{type: string, text: string}, obfuscation?: string}
 *
 * @implements ResponseContract<ContentPartType>
 */
final class ContentPart implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<ContentPartType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    /**
     * @param  array{type: string, text: string}  $part
     */
    private function __construct(
        public readonly string $type,
        public readonly string $eventId,
        public readonly string $sessionId,
        public readonly ?string $turnId,
        public readonly string $itemId,
        public readonly int $outputIndex,
        public readonly int $contentIndex,
        public readonly array $part,
        public readonly ?string $obfuscation,
        private readonly MetaInformation $meta,
    ) {}

    /**
     * @param  ContentPartType  $attributes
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
            part: $attributes['part'],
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
            'part' => $this->part,
        ];

        if ($this->obfuscation !== null) {
            $attributes['obfuscation'] = $this->obfuscation;
        }

        return $attributes;
    }
}
