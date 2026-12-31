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
 * Emitted when the recorded spend of a session crosses a percentage of its limit.
 *
 * @phpstan-type BudgetConsumedPercentageType array{type: string, event_id: string, session_id: string, threshold_percentage: int, spend_control: array{currency: 'usd', limit: int}, obfuscation?: string}
 *
 * @implements ResponseContract<BudgetConsumedPercentageType>
 */
final class BudgetConsumedPercentage implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<BudgetConsumedPercentageType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    /**
     * @param  array{currency: 'usd', limit: int}  $spendControl
     */
    private function __construct(
        public readonly string $type,
        public readonly string $eventId,
        public readonly string $sessionId,
        public readonly int $thresholdPercentage,
        public readonly array $spendControl,
        public readonly ?string $obfuscation,
        private readonly MetaInformation $meta,
    ) {}

    /**
     * @param  BudgetConsumedPercentageType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            type: $attributes['type'],
            eventId: $attributes['event_id'],
            sessionId: $attributes['session_id'],
            thresholdPercentage: $attributes['threshold_percentage'],
            spendControl: $attributes['spend_control'],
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
            'threshold_percentage' => $this->thresholdPercentage,
            'spend_control' => $this->spendControl,
        ];

        if ($this->obfuscation !== null) {
            $attributes['obfuscation'] = $this->obfuscation;
        }

        return $attributes;
    }
}
