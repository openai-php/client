<?php

use OpenAI\Responses\Agents\MemoryStores\AgentMemoryStoreListResponse;
use OpenAI\Responses\Agents\MemoryStores\AgentMemoryStoreResponse;

test('from', function () {
    $result = AgentMemoryStoreListResponse::from(agentMemoryStoreListResource(), meta());

    expect($result)
        ->object->toBe('page')
        ->data->toBeArray()->toHaveCount(2)
        ->data->each->toBeInstanceOf(AgentMemoryStoreResponse::class)
        ->hasMore->toBeFalse()
        ->next->toBeNull();
});

test('as array accessible', function () {
    $result = AgentMemoryStoreListResponse::from(agentMemoryStoreListResource(), meta());

    expect($result['object'])
        ->toBe('page');
});

test('to array', function () {
    $result = AgentMemoryStoreListResponse::from(agentMemoryStoreListResource(), meta());

    expect($result->toArray())
        ->toBe(agentMemoryStoreListResource());
});

test('fake', function () {
    $response = AgentMemoryStoreListResponse::fake();

    expect($response)
        ->toBeInstanceOf(AgentMemoryStoreListResponse::class)
        ->data->each->toBeInstanceOf(AgentMemoryStoreResponse::class);
});
