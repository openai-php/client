<?php

declare(strict_types=1);

namespace OpenAI\Contracts\Resources;

use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreDeleteResponse;
use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreListResponse;
use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreResponse;

interface AgentHistoryStoresContract
{
    /**
     * Create a history store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/history_stores/methods/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(array $parameters = []): AgentHistoryStoreResponse;

    /**
     * List the history stores in the current project.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/history_stores/methods/list
     *
     * @param  array<string, mixed>  $parameters
     */
    public function list(array $parameters = []): AgentHistoryStoreListResponse;

    /**
     * Retrieve a history store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/history_stores/methods/retrieve
     */
    public function retrieve(string $id): AgentHistoryStoreResponse;

    /**
     * Update a history store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/history_stores/methods/update
     *
     * @param  array<string, mixed>  $parameters
     */
    public function update(string $id, array $parameters): AgentHistoryStoreResponse;

    /**
     * Delete a history store. The sessions it indexed are not deleted.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/history_stores/methods/delete
     */
    public function delete(string $id): AgentHistoryStoreDeleteResponse;

    /**
     * List the sessions enrolled in a history store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/history_stores/subresources/sessions
     */
    public function sessions(): AgentHistoryStoreSessionsContract;
}
