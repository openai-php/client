<?php

declare(strict_types=1);

namespace OpenAI\Responses\Agents\Sessions\Streaming;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Responses\Agents\Sessions\Objects\OutcomeEvaluation as OutcomeEvaluationObject;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Concerns\HasMetaInformation;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * Emitted while a turn is checked against the outcome of its session.
 *
 * @phpstan-import-type OutcomeEvaluationType from OutcomeEvaluationObject
 *
 * @phpstan-type OutcomeEvaluationEventType array{type: string, event_id: string, session_id: string, turn_id: string, evaluation: OutcomeEvaluationType, obfuscation?: string}
 *
 * @implements ResponseContract<OutcomeEvaluationEventType>
 */
final class OutcomeEvaluation implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<OutcomeEvaluationEventType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    private function __construct(
        public readonly string $type,
        public readonly string $eventId,
        public readonly string $sessionId,
        public readonly string $turnId,
        public readonly OutcomeEvaluationObject $evaluation,
        public readonly ?string $obfuscation,
        private readonly MetaInformation $meta,
    ) {}

    /**
     * @param  OutcomeEvaluationEventType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            type: $attributes['type'],
            eventId: $attributes['event_id'],
            sessionId: $attributes['session_id'],
            turnId: $attributes['turn_id'],
            evaluation: OutcomeEvaluationObject::from($attributes['evaluation']),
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
            'evaluation' => $this->evaluation->toArray(),
        ];

        if ($this->obfuscation !== null) {
            $attributes['obfuscation'] = $this->obfuscation;
        }

        return $attributes;
    }
}
