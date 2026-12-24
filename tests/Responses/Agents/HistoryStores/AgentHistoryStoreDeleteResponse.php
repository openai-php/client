<?php

use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreDeleteResponse;

test('from', function () {
    $result = AgentHistoryStoreDeleteResponse::from(agentHistoryStoreDeleteResource(), meta());

    expect($result)
        ->id->toBe('histstore_abc123')
        ->deleted->toBeTrue();
});

test('as array accessible', function () {
    $result = AgentHistoryStoreDeleteResponse::from(agentHistoryStoreDeleteResource(), meta());

    expect($result['deleted'])
        ->toBe(true);
});

test('to array', function () {
    $result = AgentHistoryStoreDeleteResponse::from(agentHistoryStoreDeleteResource(), meta());

    expect($result->toArray())
        ->toBe(agentHistoryStoreDeleteResource());
});

test('fake', function () {
    $response = AgentHistoryStoreDeleteResponse::fake();

    expect($response)
        ->toBeInstanceOf(AgentHistoryStoreDeleteResponse::class);
});
