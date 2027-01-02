<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output\ComputerAction;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type WaitType array{type: 'wait'}
 *
 * @implements ResponseContract<WaitType>
 */
final readonly class OutputComputerActionWait implements ResponseContract
{
    /**
     * @use ArrayAccessible<WaitType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'wait'  $type
     */
    private function __construct(
        public string $type,
    ) {}

    /**
     * @param  WaitType  $attributes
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
