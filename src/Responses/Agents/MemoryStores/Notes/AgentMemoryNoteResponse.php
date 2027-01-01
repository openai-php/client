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
 * @phpstan-type AgentMemoryNoteType array{id: string, content: string, created_at: int, path: string, revision: int, updated_at: int}
 *
 * @implements ResponseContract<AgentMemoryNoteType>
 */
final readonly class AgentMemoryNoteResponse implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<AgentMemoryNoteType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    private function __construct(
        public string $id,
        public string $content,
        public int $createdAt,
        public string $path,
        public int $revision,
        public int $updatedAt,
        private MetaInformation $meta,
    ) {}

    /**
     * Acts as static factory, and returns a new Response instance.
     *
     * @param  AgentMemoryNoteType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            id: $attributes['id'],
            content: $attributes['content'],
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
            'content' => $this->content,
            'created_at' => $this->createdAt,
            'path' => $this->path,
            'revision' => $this->revision,
            'updated_at' => $this->updatedAt,
        ];
    }
}
