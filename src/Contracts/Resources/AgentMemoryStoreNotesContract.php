<?php

declare(strict_types=1);

namespace OpenAI\Contracts\Resources;

use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteDeleteResponse;
use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteListResponse;
use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteResponse;

interface AgentMemoryStoreNotesContract
{
    /**
     * Create a note in a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/subresources/notes/methods/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(string $storeId, array $parameters): AgentMemoryNoteResponse;

    /**
     * List the notes in a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/subresources/notes/methods/list
     *
     * @param  array<string, mixed>  $parameters
     */
    public function list(string $storeId, array $parameters = []): AgentMemoryNoteListResponse;

    /**
     * Retrieve a note from a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/subresources/notes/methods/retrieve
     */
    public function retrieve(string $storeId, string $noteId): AgentMemoryNoteResponse;

    /**
     * Update a note in a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/subresources/notes/methods/update
     *
     * @param  array<string, mixed>  $parameters
     */
    public function update(string $storeId, string $noteId, array $parameters): AgentMemoryNoteResponse;

    /**
     * Delete a note from a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/subresources/notes/methods/delete
     *
     * @param  array<string, mixed>  $parameters
     */
    public function delete(string $storeId, string $noteId, array $parameters): AgentMemoryNoteDeleteResponse;
}
