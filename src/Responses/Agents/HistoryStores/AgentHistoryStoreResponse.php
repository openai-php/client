<?php

declare(strict_types=1);

namespace OpenAI\Responses\Agents\HistoryStores;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Concerns\HasMetaInformation;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type AgentHistoryStoreType array{id: string, created_at: int, metadata: array<string, string>|null, name: string|null}
 *
 * @implements ResponseContract<AgentHistoryStoreType>
 */
final class AgentHistoryStoreResponse implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<AgentHistoryStoreType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    /**
     * @param  array<string, string>|null  $metadata
     */
    private function __construct(
        public readonly string $id,
        public readonly int $createdAt,
        public readonly ?array $metadata,
        public readonly ?string $name,
        private readonly MetaInformation $meta,
    ) {}

    /**
     * Acts as static factory, and returns a new Response instance.
     *
     * @param  AgentHistoryStoreType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            id: $attributes['id'],
            createdAt: $attributes['created_at'],
            metadata: $attributes['metadata'],
            name: $attributes['name'],
            meta: $meta,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'created_at' => $this->createdAt,
            'metadata' => $this->metadata,
            'name' => $this->name,
        ];
    }
}
