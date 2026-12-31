<?php

use OpenAI\Responses\Agents\MemoryStores\Notes\AgentMemoryNoteDeleteResponse;

test('from', function () {
    $result = AgentMemoryNoteDeleteResponse::from(agentMemoryNoteDeleteResource(), meta());

    expect($result)
        ->id->toBe('note_abc123')
        ->deleted->toBeTrue();
});

test('as array accessible', function () {
    $result = AgentMemoryNoteDeleteResponse::from(agentMemoryNoteDeleteResource(), meta());

    expect($result['deleted'])
        ->toBe(true);
});

test('to array', function () {
    $result = AgentMemoryNoteDeleteResponse::from(agentMemoryNoteDeleteResource(), meta());

    expect($result->toArray())
        ->toBe(agentMemoryNoteDeleteResource());
});

test('fake', function () {
    $response = AgentMemoryNoteDeleteResponse::fake();

    expect($response)
        ->toBeInstanceOf(AgentMemoryNoteDeleteResponse::class);
});
