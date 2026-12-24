<?php

namespace OpenAI\Testing\Resources;

use OpenAI\Contracts\Resources\AgentHistoryStoresContract;
use OpenAI\Contracts\Resources\AgentHistoryStoreSessionsContract;
use OpenAI\Resources\AgentHistoryStores;
use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreDeleteResponse;
use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreListResponse;
use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreResponse;
use OpenAI\Testing\Resources\Concerns\Testable;

final class AgentHistoryStoresTestResource implements AgentHistoryStoresContract
{
    use Testable;

    public function resource(): string
    {
        return AgentHistoryStores::class;
    }

    public function create(array $parameters = []): AgentHistoryStoreResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function list(array $parameters = []): AgentHistoryStoreListResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function retrieve(string $id): AgentHistoryStoreResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function update(string $id, array $parameters): AgentHistoryStoreResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function delete(string $id): AgentHistoryStoreDeleteResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function sessions(): AgentHistoryStoreSessionsContract
    {
        return new AgentHistoryStoreSessionsTestResource($this->fake);
    }
}
