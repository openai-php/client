<?php

declare(strict_types=1);

namespace OpenAI\Responses\Agents\MemoryStores\Notes;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Concerns\HasMetaInformation;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type AgentMemoryNoteMetadataType array{id: string, created_at: int, path: string, revision: int, updated_at: int}
 *
 * @implements ResponseContract<AgentMemoryNoteMetadataType>
 */
final class AgentMemoryNoteMetadataResponse implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<AgentMemoryNoteMetadataType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    private function __construct(
        public readonly string $id,
        public readonly int $createdAt,
        public readonly string $path,
        public readonly int $revision,
        public readonly int $updatedAt,
        private readonly MetaInformation $meta,
    ) {}

    /**
     * Acts as static factory, and returns a new Response instance.
     *
     * @param  AgentMemoryNoteMetadataType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            id: $attributes['id'],
            createdAt: $attributes['created_at'],
            path: $attributes['path'],
            revision: $attributes['revision'],
            updatedAt: $attributes['updated_at'],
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
            'path' => $this->path,
            'revision' => $this->revision,
            'updated_at' => $this->updatedAt,
        ];
    }
}
