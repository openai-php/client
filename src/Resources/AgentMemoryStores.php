<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\Resources\AgentMemoryStoreNotesContract;
use OpenAI\Contracts\Resources\AgentMemoryStoresContract;
use OpenAI\Responses\Agents\MemoryStores\AgentMemoryStoreListResponse;
use OpenAI\Responses\Agents\MemoryStores\AgentMemoryStoreResponse;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\Response;

/**
 * @phpstan-import-type AgentMemoryStoreType from AgentMemoryStoreResponse
 * @phpstan-import-type AgentMemoryStoreListType from AgentMemoryStoreListResponse
 */
final class AgentMemoryStores extends Resource implements AgentMemoryStoresContract
{
    /**
     * Create a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/methods/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(array $parameters = []): AgentMemoryStoreResponse
    {
        $payload = Payload::create('agents/memory_stores', $parameters)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentMemoryStoreType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentMemoryStoreResponse::from($response->data(), $response->meta()));
    }

    /**
     * List the memory stores in the current project.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/methods/list
     *
     * @param  array<string, mixed>  $parameters
     */
    public function list(array $parameters = []): AgentMemoryStoreListResponse
    {
        $payload = Payload::list('agents/memory_stores', $parameters)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentMemoryStoreListType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentMemoryStoreListResponse::from($response->data(), $response->meta()));
    }

    /**
     * Retrieve a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/methods/retrieve
     */
    public function retrieve(string $id): AgentMemoryStoreResponse
    {
        $payload = Payload::retrieve('agents/memory_stores', $id)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentMemoryStoreType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentMemoryStoreResponse::from($response->data(), $response->meta()));
    }

    /**
     * Update a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/methods/update
     *
     * @param  array<string, mixed>  $parameters
     */
    public function update(string $id, array $parameters): AgentMemoryStoreResponse
    {
        $payload = Payload::modify('agents/memory_stores', $id, $parameters)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentMemoryStoreType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentMemoryStoreResponse::from($response->data(), $response->meta()));
    }

    /**
     * Manage the notes in a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/subresources/notes
     */
    public function notes(): AgentMemoryStoreNotesContract
    {
        return new AgentMemoryStoreNotes($this->transporter, $this->events);
    }
}
