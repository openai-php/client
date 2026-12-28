<?php

use OpenAI\Resources\AgentHistoryStoreSessions;
use OpenAI\Responses\Agents\HistoryStores\Sessions\AgentHistoryStoreSessionListResponse;
use OpenAI\Testing\ClientFake;

it('records an agent history store sessions list request', function () {
    $fake = new ClientFake([
        AgentHistoryStoreSessionListResponse::fake(),
    ]);

    $fake->agents()->historyStores()->sessions()->list('histstore_abc123', [
        'limit' => 10,
    ]);

    $fake->assertSent(AgentHistoryStoreSessions::class, function ($method, $storeId, $parameters): bool {
        return $method === 'list' &&
            $storeId === 'histstore_abc123' &&
            $parameters['limit'] === 10;
    });
});
