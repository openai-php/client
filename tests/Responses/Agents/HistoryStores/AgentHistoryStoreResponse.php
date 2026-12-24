<?php

use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreResponse;

test('from', function () {
    $result = AgentHistoryStoreResponse::from(agentHistoryStoreResource(), meta());

    expect($result)
        ->id->toBe('histstore_abc123')
        ->createdAt->toBe(1760000000)
        ->metadata->toBe(['team' => 'support'])
        ->name->toBe('Support history');
});

test('as array accessible', function () {
    $result = AgentHistoryStoreResponse::from(agentHistoryStoreResource(), meta());

    expect($result['id'])
        ->toBe('histstore_abc123');
});

test('to array', function () {
    $result = AgentHistoryStoreResponse::from(agentHistoryStoreResource(), meta());

    expect($result->toArray())
        ->toBe(agentHistoryStoreResource());
});

test('fake', function () {
    $response = AgentHistoryStoreResponse::fake();

    expect($response)
        ->toBeInstanceOf(AgentHistoryStoreResponse::class);
});
