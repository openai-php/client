<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type ToolUsageWebSearchType array{num_requests: int}
 *
 * @implements ResponseContract<ToolUsageWebSearchType>
 */
final class CreateResponseToolUsageWebSearch implements ResponseContract
{
    /**
     * @use ArrayAccessible<ToolUsageWebSearchType>
     */
    use ArrayAccessible;

    use Fakeable;

    private function __construct(
        public readonly int $numRequests,
    ) {}

    /**
     * @param  ToolUsageWebSearchType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            numRequests: $attributes['num_requests'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'num_requests' => $this->numRequests,
        ];
    }
}
