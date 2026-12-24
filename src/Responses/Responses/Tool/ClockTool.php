<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Tool;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type ClockToolType array{type: 'clock'}
 *
 * @implements ResponseContract<ClockToolType>
 */
final class ClockTool implements ResponseContract
{
    /**
     * @use ArrayAccessible<ClockToolType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'clock'  $type
     */
    private function __construct(
        public readonly string $type,
    ) {}

    /**
     * @param  ClockToolType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
        ];
    }
}
