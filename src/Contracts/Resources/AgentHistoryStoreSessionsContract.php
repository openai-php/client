<?php

declare(strict_types=1);

namespace OpenAI\Contracts\Resources;

use OpenAI\Responses\Agents\HistoryStores\Sessions\AgentHistoryStoreSessionListResponse;

interface AgentHistoryStoreSessionsContract
{
    /**
     * List the sessions enrolled in a history store.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/history_stores/subresources/sessions/methods/list
     *
     * @param  array<string, mixed>  $parameters
     */
    public function list(string $storeId, array $parameters = []): AgentHistoryStoreSessionListResponse;
}
