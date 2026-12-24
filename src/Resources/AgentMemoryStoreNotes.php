<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\Resources\AgentMemoryStoreNotesContract;
use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteDeleteResponse;
use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteListResponse;
use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteResponse;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\Response;

/**
 * @phpstan-import-type AgentMemoryNoteType from AgentMemoryNoteResponse
 * @phpstan-import-type AgentMemoryNoteListType from AgentMemoryNoteListResponse
 * @phpstan-import-type AgentMemoryNoteDeleteType from AgentMemoryNoteDeleteResponse
 */
final class AgentMemoryStoreNotes extends Resource implements AgentMemoryStoreNotesContract
{
    /**
     * Create a note in a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/subresources/notes/methods/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(string $storeId, array $parameters): AgentMemoryNoteResponse
    {
        $payload = Payload::create("agents/memory_stores/$storeId/notes", $parameters)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentMemoryNoteType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentMemoryNoteResponse::from($response->data(), $response->meta()));
    }

    /**
     * List the notes in a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/subresources/notes/methods/list
     *
     * @param  array<string, mixed>  $parameters
     */
    public function list(string $storeId, array $parameters = []): AgentMemoryNoteListResponse
    {
        $payload = Payload::list("agents/memory_stores/$storeId/notes", $parameters)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentMemoryNoteListType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentMemoryNoteListResponse::from($response->data(), $response->meta()));
    }

    /**
     * Retrieve a note from a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/subresources/notes/methods/retrieve
     */
    public function retrieve(string $storeId, string $noteId): AgentMemoryNoteResponse
    {
        $payload = Payload::retrieve("agents/memory_stores/$storeId/notes", $noteId)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentMemoryNoteType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentMemoryNoteResponse::from($response->data(), $response->meta()));
    }

    /**
     * Update a note in a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/subresources/notes/methods/update
     *
     * @param  array<string, mixed>  $parameters
     */
    public function update(string $storeId, string $noteId, array $parameters): AgentMemoryNoteResponse
    {
        $payload = Payload::modify("agents/memory_stores/$storeId/notes", $noteId, $parameters)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentMemoryNoteType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentMemoryNoteResponse::from($response->data(), $response->meta()));
    }

    /**
     * Delete a note from a memory store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/memory_stores/subresources/notes/methods/delete
     *
     * @param  array<string, mixed>  $parameters
     */
    public function delete(string $storeId, string $noteId, array $parameters): AgentMemoryNoteDeleteResponse
    {
        $payload = Payload::delete("agents/memory_stores/$storeId/notes", $noteId, $parameters)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentMemoryNoteDeleteType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentMemoryNoteDeleteResponse::from($response->data(), $response->meta()));
    }
}
