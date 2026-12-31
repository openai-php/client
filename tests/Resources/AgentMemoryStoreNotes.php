<?php

use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteDeleteResponse;
use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteListResponse;
use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteMetadataResponse;
use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteResponse;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\ValueObjects\Transporter\Response;

test('create', function () {
    $client = mockClient('POST', 'agents/memory_stores/memstore_abc123/notes', [
        'path' => 'customers/acme/preferences.md',
        'content' => 'The customer prefers email over phone calls.',
    ], Response::from(agentMemoryNoteResource(), metaHeaders()));

    $result = $client->agents()->memoryStores()->notes()->create('memstore_abc123', [
        'path' => 'customers/acme/preferences.md',
        'content' => 'The customer prefers email over phone calls.',
    ]);

    expect($result)
        ->toBeInstanceOf(AgentMemoryNoteResponse::class)
        ->id->toBe('note_abc123')
        ->content->toBe('The customer prefers email over phone calls.')
        ->createdAt->toBe(1760000000)
        ->path->toBe('customers/acme/preferences.md')
        ->revision->toBe(1)
        ->updatedAt->toBe(1760000000);

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('list', function () {
    $client = mockClient('GET', 'agents/memory_stores/memstore_abc123/notes', [
        'limit' => 10,
    ], Response::from(agentMemoryNoteListResource(), metaHeaders()));

    $result = $client->agents()->memoryStores()->notes()->list('memstore_abc123', [
        'limit' => 10,
    ]);

    expect($result)
        ->toBeInstanceOf(AgentMemoryNoteListResponse::class)
        ->object->toBe('list')
        ->data->toBeArray()->toHaveCount(2)
        ->data->each->toBeInstanceOf(AgentMemoryNoteMetadataResponse::class)
        ->firstId->toBe('note_abc123')
        ->lastId->toBe('note_def456')
        ->hasMore->toBeFalse();

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('retrieve', function () {
    $client = mockClient('GET', 'agents/memory_stores/memstore_abc123/notes/note_abc123', [], Response::from(agentMemoryNoteResource(), metaHeaders()));

    $result = $client->agents()->memoryStores()->notes()->retrieve('memstore_abc123', 'note_abc123');

    expect($result)
        ->toBeInstanceOf(AgentMemoryNoteResponse::class)
        ->id->toBe('note_abc123')
        ->revision->toBe(1);

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('update', function () {
    $client = mockClient('POST', 'agents/memory_stores/memstore_abc123/notes/note_abc123', [
        'content' => 'The customer prefers email over phone calls.',
        'expected_revision' => 1,
    ], Response::from(agentMemoryNoteResource(), metaHeaders()));

    $result = $client->agents()->memoryStores()->notes()->update('memstore_abc123', 'note_abc123', [
        'content' => 'The customer prefers email over phone calls.',
        'expected_revision' => 1,
    ]);

    expect($result)
        ->toBeInstanceOf(AgentMemoryNoteResponse::class)
        ->content->toBe('The customer prefers email over phone calls.');

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('delete', function () {
    $client = mockClient('DELETE', 'agents/memory_stores/memstore_abc123/notes/note_abc123', [
        'expected_revision' => 1,
    ], Response::from(agentMemoryNoteDeleteResource(), metaHeaders()));

    $result = $client->agents()->memoryStores()->notes()->delete('memstore_abc123', 'note_abc123', [
        'expected_revision' => 1,
    ]);

    expect($result)
        ->toBeInstanceOf(AgentMemoryNoteDeleteResponse::class)
        ->id->toBe('note_abc123')
        ->deleted->toBeTrue();

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});
