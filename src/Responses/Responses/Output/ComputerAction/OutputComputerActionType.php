<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output\ComputerAction;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type TypeType array{text: string, type: 'type'}
 *
 * @implements ResponseContract<TypeType>
 */
final readonly class OutputComputerActionType implements ResponseContract
{
    /**
     * @use ArrayAccessible<TypeType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'type'  $type
     */
    private function __construct(
        public string $text,
        public string $type,
    ) {}

    /**
     * @param  TypeType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            text: $attributes['text'],
            type: $attributes['type'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'text' => $this->text,
            'type' => $this->type,
        ];
    }
}
