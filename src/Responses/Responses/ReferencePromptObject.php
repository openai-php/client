<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type ReferencePromptObjectType array{id: string, variables?: array<string, string>|null, version?: string|null}
 *
 * @implements ResponseContract<ReferencePromptObjectType>
 */
final readonly class ReferencePromptObject implements ResponseContract
{
    /**
     * @use ArrayAccessible<ReferencePromptObjectType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  array<string, string>|null  $variables
     */
    private function __construct(
        public string $id,
        public ?array $variables = null,
        public ?string $version = null,
    ) {}

    /**
     * @param  ReferencePromptObjectType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: $attributes['id'],
            variables: $attributes['variables'] ?? null,
            version: $attributes['version'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'variables' => $this->variables,
            'version' => $this->version,
        ];
    }
}
