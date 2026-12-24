<?php

declare(strict_types=1);

namespace OpenAI\Contracts\Resources;

use OpenAI\Responses\Agents\MemoryStores\AgentMemoryStoreListResponse;
use OpenAI\Responses\Agents\MemoryStores\AgentMemoryStoreResponse;

interface AgentMemoryStoresContract
{
    /**
     * Create a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/methods/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(array $parameters = []): AgentMemoryStoreResponse;

    /**
     * List the memory stores in the current project.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/methods/list
     *
     * @param  array<string, mixed>  $parameters
     */
    public function list(array $parameters = []): AgentMemoryStoreListResponse;

    /**
     * Retrieve a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/methods/retrieve
     */
    public function retrieve(string $id): AgentMemoryStoreResponse;

    /**
     * Update a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/methods/update
     *
     * @param  array<string, mixed>  $parameters
     */
    public function update(string $id, array $parameters): AgentMemoryStoreResponse;

    /**
     * Manage the notes in a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/subresources/notes
     */
    public function notes(): AgentMemoryStoreNotesContract;
}
