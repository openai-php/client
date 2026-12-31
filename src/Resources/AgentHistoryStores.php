<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\Resources\AgentHistoryStoresContract;
use OpenAI\Contracts\Resources\AgentHistoryStoreSessionsContract;
use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreDeleteResponse;
use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreListResponse;
use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreResponse;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\Response;

/**
 * @phpstan-import-type AgentHistoryStoreType from AgentHistoryStoreResponse
 * @phpstan-import-type AgentHistoryStoreListType from AgentHistoryStoreListResponse
 * @phpstan-import-type AgentHistoryStoreDeleteType from AgentHistoryStoreDeleteResponse
 */
final class AgentHistoryStores extends Resource implements AgentHistoryStoresContract
{
    /**
     * Create a history store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/history_stores/methods/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(array $parameters = []): AgentHistoryStoreResponse
    {
        $payload = Payload::create('agents/history_stores', $parameters)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentHistoryStoreType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentHistoryStoreResponse::from($response->data(), $response->meta()));
    }

    /**
     * List the history stores in the current project.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/history_stores/methods/list
     *
     * @param  array<string, mixed>  $parameters
     */
    public function list(array $parameters = []): AgentHistoryStoreListResponse
    {
        $payload = Payload::list('agents/history_stores', $parameters)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentHistoryStoreListType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentHistoryStoreListResponse::from($response->data(), $response->meta()));
    }

    /**
     * Retrieve a history store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/history_stores/methods/retrieve
     */
    public function retrieve(string $id): AgentHistoryStoreResponse
    {
        $payload = Payload::retrieve('agents/history_stores', $id)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentHistoryStoreType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentHistoryStoreResponse::from($response->data(), $response->meta()));
    }

    /**
     * Update a history store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/history_stores/methods/update
     *
     * @param  array<string, mixed>  $parameters
     */
    public function update(string $id, array $parameters): AgentHistoryStoreResponse
    {
        $payload = Payload::modify('agents/history_stores', $id, $parameters)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentHistoryStoreType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentHistoryStoreResponse::from($response->data(), $response->meta()));
    }

    /**
     * Delete a history store. The sessions it indexed are not deleted.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/history_stores/methods/delete
     */
    public function delete(string $id): AgentHistoryStoreDeleteResponse
    {
        $payload = Payload::delete('agents/history_stores', $id)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentHistoryStoreDeleteType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentHistoryStoreDeleteResponse::from($response->data(), $response->meta()));
    }

    /**
     * List the sessions enrolled in a history store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/history_stores/subresources/sessions
     */
    public function sessions(): AgentHistoryStoreSessionsContract
    {
        return new AgentHistoryStoreSessions($this->transporter, $this->events);
    }
}
