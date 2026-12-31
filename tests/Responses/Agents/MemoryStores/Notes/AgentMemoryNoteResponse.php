<?php

use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteResponse;

test('from', function () {
    $result = AgentMemoryNoteResponse::from(agentMemoryNoteResource(), meta());

    expect($result)
        ->id->toBe('note_abc123')
        ->content->toBe('The customer prefers email over phone calls.')
        ->path->toBe('customers/acme/preferences.md')
        ->revision->toBe(1)
        ->updatedAt->toBe(1760000000);
});

test('as array accessible', function () {
    $result = AgentMemoryNoteResponse::from(agentMemoryNoteResource(), meta());

    expect($result['revision'])
        ->toBe(1);
});

test('to array', function () {
    $result = AgentMemoryNoteResponse::from(agentMemoryNoteResource(), meta());

    expect($result->toArray())
        ->toBe(agentMemoryNoteResource());
});

test('fake', function () {
    $response = AgentMemoryNoteResponse::fake();

    expect($response)
        ->toBeInstanceOf(AgentMemoryNoteResponse::class);
});
