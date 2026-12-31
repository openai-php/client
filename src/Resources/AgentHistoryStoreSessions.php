<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\Resources\AgentHistoryStoreSessionsContract;
use OpenAI\Responses\Agents\HistoryStores\Sessions\AgentHistoryStoreSessionListResponse;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\Response;

/**
 * @phpstan-import-type AgentHistoryStoreSessionListType from AgentHistoryStoreSessionListResponse
 */
final class AgentHistoryStoreSessions extends Resource implements AgentHistoryStoreSessionsContract
{
    /**
     * List the sessions enrolled in a history store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/history_stores/subresources/sessions/methods/list
     *
     * @param  array<string, mixed>  $parameters
     */
    public function list(string $storeId, array $parameters = []): AgentHistoryStoreSessionListResponse
    {
        $payload = Payload::list("agents/history_stores/$storeId/sessions", $parameters)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentHistoryStoreSessionListType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentHistoryStoreSessionListResponse::from($response->data(), $response->meta()));
    }
}
