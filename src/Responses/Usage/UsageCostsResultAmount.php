<?php

declare(strict_types=1);

namespace OpenAI\Responses\Usage;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type UsageCostsResultAmountType array{value: float|int|numeric-string, currency: string}
 *
 * @implements ResponseContract<array{value: float, currency: string}>
 */
final class UsageCostsResultAmount implements ResponseContract
{
    /** @use ArrayAccessible<array{value: float, currency: string}> */
    use ArrayAccessible;

    private function __construct(
        public readonly float $value,
        public readonly string $currency,
    ) {}

    /**
     * @param  UsageCostsResultAmountType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            value: (float) $attributes['value'],
            currency: $attributes['currency'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'value' => $this->value,
            'currency' => $this->currency,
        ];
    }
}
