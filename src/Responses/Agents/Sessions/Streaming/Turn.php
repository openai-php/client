<?php

declare(strict_types=1);

namespace OpenAI\Responses\Agents\Sessions\Streaming;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Responses\Agents\Sessions\Objects\Turn as TurnObject;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Concerns\HasMetaInformation;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\Responses\CreateResponseUsage;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * Emitted when a turn is created or its status changes.
 *
 * @phpstan-import-type TurnType from TurnObject
 * @phpstan-import-type UsageType from CreateResponseUsage
 *
 * @phpstan-type TurnEventType array{type: string, event_id: string, session_id: string, turn_id: string, turn: TurnType, usage?: UsageType|null, obfuscation?: string}
 *
 * @implements ResponseContract<TurnEventType>
 */
final class Turn implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<TurnEventType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    private function __construct(
        public readonly string $type,
        public readonly string $eventId,
        public readonly string $sessionId,
        public readonly string $turnId,
        public readonly TurnObject $turn,
        public readonly ?CreateResponseUsage $usage,
        private readonly bool $hasUsage,
        public readonly ?string $obfuscation,
        private readonly MetaInformation $meta,
    ) {}

    /**
     * @param  TurnEventType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            type: $attributes['type'],
            eventId: $attributes['event_id'],
            sessionId: $attributes['session_id'],
            turnId: $attributes['turn_id'],
            turn: TurnObject::from($attributes['turn']),
            usage: isset($attributes['usage']) ? CreateResponseUsage::from($attributes['usage']) : null,
            hasUsage: array_key_exists('usage', $attributes),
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
            'turn' => $this->turn->toArray(),
        ];

        if ($this->hasUsage) {
            $attributes['usage'] = $this->usage?->toArray();
        }

        if ($this->obfuscation !== null) {
            $attributes['obfuscation'] = $this->obfuscation;
        }

        return $attributes;
    }
}
