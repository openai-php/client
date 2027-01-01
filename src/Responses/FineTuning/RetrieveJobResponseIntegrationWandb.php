<?php

declare(strict_types=1);

namespace OpenAI\Responses\FineTuning;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type RetrieveJobResponseIntegrationWandbType array{project: string, entity?: ?string, name?: ?string, tags?: list<string>|null}
 *
 * @implements ResponseContract<RetrieveJobResponseIntegrationWandbType>
 */
final class RetrieveJobResponseIntegrationWandb implements ResponseContract
{
    /** @use ArrayAccessible<RetrieveJobResponseIntegrationWandbType> */
    use ArrayAccessible;

    /**
     * @param  list<string>|null  $tags
     */
    private function __construct(
        public readonly string $project,
        public readonly ?string $entity,
        public readonly ?string $name,
        public readonly ?array $tags,
    ) {}

    /**
     * @param  RetrieveJobResponseIntegrationWandbType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            $attributes['project'],
            $attributes['entity'] ?? null,
            $attributes['name'] ?? null,
            $attributes['tags'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return array_filter([
            'project' => $this->project,
            'entity' => $this->entity,
            'name' => $this->name,
            'tags' => $this->tags,
        ], static fn (mixed $value): bool => $value !== null);
    }
}
