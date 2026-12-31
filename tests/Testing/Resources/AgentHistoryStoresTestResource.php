<?php

use OpenAI\Resources\AgentHistoryStores;
use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreDeleteResponse;
use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreListResponse;
use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreResponse;
use OpenAI\Testing\ClientFake;

it('records an agent history stores create request', function () {
    $fake = new ClientFake([
        AgentHistoryStoreResponse::fake(),
    ]);

    $fake->agents()->historyStores()->create([
        'name' => 'Support history',
    ]);

    $fake->assertSent(AgentHistoryStores::class, function ($method, $parameters): bool {
        return $method === 'create' &&
            $parameters['name'] === 'Support history';
    });
});

it('records an agent history stores list request', function () {
    $fake = new ClientFake([
        AgentHistoryStoreListResponse::fake(),
    ]);

    $fake->agents()->historyStores()->list([
        'limit' => 10,
    ]);

    $fake->assertSent(AgentHistoryStores::class, function ($method, $parameters): bool {
        return $method === 'list' &&
            $parameters['limit'] === 10;
    });
});

it('records an agent history stores retrieve request', function () {
    $fake = new ClientFake([
        AgentHistoryStoreResponse::fake(),
    ]);

    $fake->agents()->historyStores()->retrieve('histstore_abc123');

    $fake->assertSent(AgentHistoryStores::class, function ($method, $id): bool {
        return $method === 'retrieve' &&
            $id === 'histstore_abc123';
    });
});

it('records an agent history stores update request', function () {
    $fake = new ClientFake([
        AgentHistoryStoreResponse::fake(),
    ]);

    $fake->agents()->historyStores()->update('histstore_abc123', [
        'name' => 'Support history',
    ]);

    $fake->assertSent(AgentHistoryStores::class, function ($method, $id, $parameters): bool {
        return $method === 'update' &&
            $id === 'histstore_abc123' &&
            $parameters['name'] === 'Support history';
    });
});

it('records an agent history stores delete request', function () {
    $fake = new ClientFake([
        AgentHistoryStoreDeleteResponse::fake(),
    ]);

    $fake->agents()->historyStores()->delete('histstore_abc123');

    $fake->assertSent(AgentHistoryStores::class, function ($method, $id): bool {
        return $method === 'delete' &&
            $id === 'histstore_abc123';
    });
});
