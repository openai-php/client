<?php

namespace OpenAI\Responses\Meta;

final readonly class MetaInformationRateLimit
{
    private function __construct(
        public ?int $limit,
        public int $remaining,
        public ?string $reset,
    ) {}

    /**
     * @param  array{limit: ?int, remaining: int, reset: ?string}  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            $attributes['limit'],
            $attributes['remaining'],
            $attributes['reset'],
        );
    }
}
