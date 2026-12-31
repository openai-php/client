<?php

use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteListResponse;
use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteMetadataResponse;

test('from', function () {
    $result = AgentMemoryNoteListResponse::from(agentMemoryNoteListResource(), meta());

    expect($result)
        ->object->toBe('list')
        ->data->toBeArray()->toHaveCount(2)
        ->data->each->toBeInstanceOf(AgentMemoryNoteMetadataResponse::class)
        ->firstId->toBe('note_abc123')
        ->lastId->toBe('note_def456')
        ->hasMore->toBeFalse();
});

test('as array accessible', function () {
    $result = AgentMemoryNoteListResponse::from(agentMemoryNoteListResource(), meta());

    expect($result['object'])
        ->toBe('list');
});

test('to array', function () {
    $result = AgentMemoryNoteListResponse::from(agentMemoryNoteListResource(), meta());

    expect($result->toArray())
        ->toBe(agentMemoryNoteListResource());
});

test('fake', function () {
    $response = AgentMemoryNoteListResponse::fake();

    expect($response)
        ->toBeInstanceOf(AgentMemoryNoteListResponse::class)
        ->data->each->toBeInstanceOf(AgentMemoryNoteMetadataResponse::class);
});
