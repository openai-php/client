<?php

use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteMetadataResponse;

test('from', function () {
    $result = AgentMemoryNoteMetadataResponse::from(agentMemoryNoteListResource()['data'][1], meta());

    expect($result)
        ->id->toBe('note_def456')
        ->createdAt->toBe(1760000200)
        ->path->toBe('customers/acme/orders.md')
        ->revision->toBe(3)
        ->updatedAt->toBe(1760000400);
});

test('as array accessible', function () {
    $result = AgentMemoryNoteMetadataResponse::from(agentMemoryNoteListResource()['data'][1], meta());

    expect($result['path'])
        ->toBe('customers/acme/orders.md');
});

test('to array', function () {
    $result = AgentMemoryNoteMetadataResponse::from(agentMemoryNoteListResource()['data'][1], meta());

    expect($result->toArray())
        ->toBe(agentMemoryNoteListResource()['data'][1]);
});

test('fake', function () {
    $response = AgentMemoryNoteMetadataResponse::fake();

    expect($response)
        ->toBeInstanceOf(AgentMemoryNoteMetadataResponse::class);
});
