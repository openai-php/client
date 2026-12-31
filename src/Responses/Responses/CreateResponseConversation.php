<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type ResponseConversationType array{id: string}
 *
 * @implements ResponseContract<ResponseConversationType>
 */
final class CreateResponseConversation implements ResponseContract
{
    /**
     * @use ArrayAccessible<ResponseConversationType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly string $id,
    ) {}

    /**
     * @param  ResponseConversationType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: $attributes['id'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
        ];
    }
}
