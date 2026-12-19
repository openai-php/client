<?php

use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreListResponse;
use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreResponse;

test('from', function () {
    $result = AgentHistoryStoreListResponse::from(agentHistoryStoreListResource(), meta());

    expect($result)
        ->object->toBe('page')
        ->data->toBeArray()->toHaveCount(2)
        ->data->each->toBeInstanceOf(AgentHistoryStoreResponse::class)
        ->hasMore->toBeFalse()
        ->next->toBeNull();
});

test('as array accessible', function () {
    $result = AgentHistoryStoreListResponse::from(agentHistoryStoreListResource(), meta());

    expect($result['object'])
        ->toBe('page');
});

test('to array', function () {
    $result = AgentHistoryStoreListResponse::from(agentHistoryStoreListResource(), meta());

    expect($result->toArray())
        ->toBe(agentHistoryStoreListResource());
});

test('fake', function () {
    $response = AgentHistoryStoreListResponse::fake();

    expect($response)
        ->toBeInstanceOf(AgentHistoryStoreListResponse::class)
        ->data->each->toBeInstanceOf(AgentHistoryStoreResponse::class);
});
