<?php

use OpenAI\Responses\Agents\MemoryStores\AgentMemoryStoreResponse;

test('from', function () {
    $result = AgentMemoryStoreResponse::from(agentMemoryStoreResource(), meta());

    expect($result)
        ->id->toBe('memstore_abc123')
        ->createdAt->toBe(1760000000)
        ->metadata->toBe(['team' => 'support'])
        ->name->toBe('Support memory');
});

test('as array accessible', function () {
    $result = AgentMemoryStoreResponse::from(agentMemoryStoreResource(), meta());

    expect($result['id'])
        ->toBe('memstore_abc123');
});

test('to array', function () {
    $result = AgentMemoryStoreResponse::from(agentMemoryStoreResource(), meta());

    expect($result->toArray())
        ->toBe(agentMemoryStoreResource());
});

test('fake', function () {
    $response = AgentMemoryStoreResponse::fake();

    expect($response)
        ->toBeInstanceOf(AgentMemoryStoreResponse::class);
});
