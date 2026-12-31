<?php

use OpenAI\Resources\AgentMemoryStoreNotes;
use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteDeleteResponse;
use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteListResponse;
use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteResponse;
use OpenAI\Testing\ClientFake;

it('records an agent memory note create request', function () {
    $fake = new ClientFake([
        AgentMemoryNoteResponse::fake(),
    ]);

    $fake->agents()->memoryStores()->notes()->create('memstore_abc123', [
        'path' => 'customers/acme/preferences.md',
        'content' => 'The customer prefers email over phone calls.',
    ]);

    $fake->assertSent(AgentMemoryStoreNotes::class, function ($method, $storeId, $parameters): bool {
        return $method === 'create' &&
            $storeId === 'memstore_abc123' &&
            $parameters['path'] === 'customers/acme/preferences.md';
    });
});

it('records an agent memory note list request', function () {
    $fake = new ClientFake([
        AgentMemoryNoteListResponse::fake(),
    ]);

    $fake->agents()->memoryStores()->notes()->list('memstore_abc123', [
        'limit' => 10,
    ]);

    $fake->assertSent(AgentMemoryStoreNotes::class, function ($method, $storeId, $parameters): bool {
        return $method === 'list' &&
            $storeId === 'memstore_abc123' &&
            $parameters['limit'] === 10;
    });
});

it('records an agent memory note retrieve request', function () {
    $fake = new ClientFake([
        AgentMemoryNoteResponse::fake(),
    ]);

    $fake->agents()->memoryStores()->notes()->retrieve('memstore_abc123', 'note_abc123');

    $fake->assertSent(AgentMemoryStoreNotes::class, function ($method, $storeId, $noteId): bool {
        return $method === 'retrieve' &&
            $storeId === 'memstore_abc123' &&
            $noteId === 'note_abc123';
    });
});

it('records an agent memory note update request', function () {
    $fake = new ClientFake([
        AgentMemoryNoteResponse::fake(),
    ]);

    $fake->agents()->memoryStores()->notes()->update('memstore_abc123', 'note_abc123', [
        'content' => 'The customer prefers email.',
        'expected_revision' => 1,
    ]);

    $fake->assertSent(AgentMemoryStoreNotes::class, function ($method, $storeId, $noteId, $parameters): bool {
        return $method === 'update' &&
            $noteId === 'note_abc123' &&
            $parameters['expected_revision'] === 1;
    });
});

it('records an agent memory note delete request', function () {
    $fake = new ClientFake([
        AgentMemoryNoteDeleteResponse::fake(),
    ]);

    $fake->agents()->memoryStores()->notes()->delete('memstore_abc123', 'note_abc123', [
        'expected_revision' => 1,
    ]);

    $fake->assertSent(AgentMemoryStoreNotes::class, function ($method, $storeId, $noteId, $parameters): bool {
        return $method === 'delete' &&
            $noteId === 'note_abc123' &&
            $parameters['expected_revision'] === 1;
    });
});
