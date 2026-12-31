<?php

use OpenAI\Resources\AgentMemoryStores;
use OpenAI\Responses\Agents\MemoryStores\AgentMemoryStoreListResponse;
use OpenAI\Responses\Agents\MemoryStores\AgentMemoryStoreResponse;
use OpenAI\Testing\ClientFake;

it('records an agent memory stores create request', function () {
    $fake = new ClientFake([
        AgentMemoryStoreResponse::fake(),
    ]);

    $fake->agents()->memoryStores()->create([
        'name' => 'Support memory',
    ]);

    $fake->assertSent(AgentMemoryStores::class, function ($method, $parameters): bool {
        return $method === 'create' &&
            $parameters['name'] === 'Support memory';
    });
});

it('records an agent memory stores list request', function () {
    $fake = new ClientFake([
        AgentMemoryStoreListResponse::fake(),
    ]);

    $fake->agents()->memoryStores()->list([
        'limit' => 10,
    ]);

    $fake->assertSent(AgentMemoryStores::class, function ($method, $parameters): bool {
        return $method === 'list' &&
            $parameters['limit'] === 10;
    });
});

it('records an agent memory stores retrieve request', function () {
    $fake = new ClientFake([
        AgentMemoryStoreResponse::fake(),
    ]);

    $fake->agents()->memoryStores()->retrieve('memstore_abc123');

    $fake->assertSent(AgentMemoryStores::class, function ($method, $id): bool {
        return $method === 'retrieve' &&
            $id === 'memstore_abc123';
    });
});

it('records an agent memory stores update request', function () {
    $fake = new ClientFake([
        AgentMemoryStoreResponse::fake(),
    ]);

    $fake->agents()->memoryStores()->update('memstore_abc123', [
        'name' => 'Support memory',
    ]);

    $fake->assertSent(AgentMemoryStores::class, function ($method, $id, $parameters): bool {
        return $method === 'update' &&
            $id === 'memstore_abc123' &&
            $parameters['name'] === 'Support memory';
    });
});
