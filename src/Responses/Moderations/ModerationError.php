<?php

declare(strict_types=1);

namespace OpenAI\Responses\Moderations;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type ModerationErrorType array{type: 'error', code: string, message: string}
 *
 * @implements ResponseContract<ModerationErrorType>
 */
final class ModerationError implements ResponseContract
{
    /**
     * @use ArrayAccessible<ModerationErrorType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'error'  $type
     */
    private function __construct(
        public readonly string $type,
        public readonly string $code,
        public readonly string $message,
    ) {}

    /**
     * @param  ModerationErrorType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            code: $attributes['code'],
            message: $attributes['message'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'code' => $this->code,
            'message' => $this->message,
        ];
    }
}
