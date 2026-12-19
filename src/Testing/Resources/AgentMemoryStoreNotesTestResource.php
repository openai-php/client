<?php

namespace OpenAI\Testing\Resources;

use OpenAI\Contracts\Resources\AgentMemoryStoreNotesContract;
use OpenAI\Resources\AgentMemoryStoreNotes;
use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteDeleteResponse;
use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteListResponse;
use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteResponse;
use OpenAI\Testing\Resources\Concerns\Testable;

final class AgentMemoryStoreNotesTestResource implements AgentMemoryStoreNotesContract
{
    use Testable;

    public function resource(): string
    {
        return AgentMemoryStoreNotes::class;
    }

    public function create(string $storeId, array $parameters): AgentMemoryNoteResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function list(string $storeId, array $parameters = []): AgentMemoryNoteListResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function retrieve(string $storeId, string $noteId): AgentMemoryNoteResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function update(string $storeId, string $noteId, array $parameters): AgentMemoryNoteResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function delete(string $storeId, string $noteId, array $parameters): AgentMemoryNoteDeleteResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }
}
