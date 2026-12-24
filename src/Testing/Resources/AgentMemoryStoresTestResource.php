<?php

namespace OpenAI\Testing\Resources;

use OpenAI\Contracts\Resources\AgentMemoryStoreNotesContract;
use OpenAI\Contracts\Resources\AgentMemoryStoresContract;
use OpenAI\Resources\AgentMemoryStores;
use OpenAI\Responses\Agents\MemoryStores\AgentMemoryStoreListResponse;
use OpenAI\Responses\Agents\MemoryStores\AgentMemoryStoreResponse;
use OpenAI\Testing\Resources\Concerns\Testable;

final class AgentMemoryStoresTestResource implements AgentMemoryStoresContract
{
    use Testable;

    public function resource(): string
    {
        return AgentMemoryStores::class;
    }

    public function create(array $parameters = []): AgentMemoryStoreResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function list(array $parameters = []): AgentMemoryStoreListResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function retrieve(string $id): AgentMemoryStoreResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function update(string $id, array $parameters): AgentMemoryStoreResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function notes(): AgentMemoryStoreNotesContract
    {
        return new AgentMemoryStoreNotesTestResource($this->fake);
    }
}
