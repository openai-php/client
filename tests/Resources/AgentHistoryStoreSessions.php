<?php

use OpenAI\Responses\Agents\HistoryStores\Sessions\AgentHistoryStoreSessionListResponse;
use OpenAI\Responses\Agents\Sessions\AgentSessionResponse;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\ValueObjects\Transporter\Response;

test('list', function () {
    $client = mockClient('GET', 'agents/history_stores/histstore_abc123/sessions', [
        'limit' => 10,
    ], Response::from(agentHistoryStoreSessionListResource(), metaHeaders()));

    $result = $client->agents()->historyStores()->sessions()->list('histstore_abc123', [
        'limit' => 10,
    ]);

    expect($result)
        ->toBeInstanceOf(AgentHistoryStoreSessionListResponse::class)
        ->object->toBe('page')
        ->data->toBeArray()->toHaveCount(1)
        ->data->each->toBeInstanceOf(AgentSessionResponse::class)
        ->hasMore->toBeTrue()
        ->next->toBe('cursor_abc123');

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});
