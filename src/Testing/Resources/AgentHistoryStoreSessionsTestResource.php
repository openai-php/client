<?php

namespace OpenAI\Testing\Resources;

use OpenAI\Contracts\Resources\AgentHistoryStoreSessionsContract;
use OpenAI\Resources\AgentHistoryStoreSessions;
use OpenAI\Responses\Agents\HistoryStores\Sessions\AgentHistoryStoreSessionListResponse;
use OpenAI\Testing\Resources\Concerns\Testable;

final class AgentHistoryStoreSessionsTestResource implements AgentHistoryStoreSessionsContract
{
    use Testable;

    public function resource(): string
    {
        return AgentHistoryStoreSessions::class;
    }

    public function list(string $storeId, array $parameters = []): AgentHistoryStoreSessionListResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }
}
