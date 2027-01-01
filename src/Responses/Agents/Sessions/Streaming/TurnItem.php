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
 * Emitted when an item is added to, or finished in, a turn.
 *
 * @phpstan-type TurnItemType array{type: string, event_id: string, session_id: string, turn_id: string|null, output_index: int|null, item: array<string, mixed>, obfuscation?: string}
 *
 * @implements ResponseContract<TurnItemType>
 */
final readonly class TurnItem implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<TurnItemType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    /**
     * @param  array<string, mixed>  $item
     */
    private function __construct(
        public string $type,
        public string $eventId,
        public string $sessionId,
        public ?string $turnId,
        public ?int $outputIndex,
        public array $item,
        public ?string $obfuscation,
        private MetaInformation $meta,
    ) {}

    /**
     * @param  TurnItemType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            type: $attributes['type'],
            eventId: $attributes['event_id'],
            sessionId: $attributes['session_id'],
            turnId: $attributes['turn_id'],
            outputIndex: $attributes['output_index'],
            item: $attributes['item'],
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
            'output_index' => $this->outputIndex,
            'item' => $this->item,
        ];

        if ($this->obfuscation !== null) {
            $attributes['obfuscation'] = $this->obfuscation;
        }

        return $attributes;
    }
}
