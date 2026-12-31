<?php

use OpenAI\Responses\Agents\HistoryStores\Sessions\AgentHistoryStoreSessionListResponse;
use OpenAI\Responses\Agents\Sessions\AgentSessionResponse;

test('from', function () {
    $result = AgentHistoryStoreSessionListResponse::from(agentHistoryStoreSessionListResource(), meta());

    expect($result)
        ->object->toBe('page')
        ->data->toBeArray()->toHaveCount(1)
        ->data->each->toBeInstanceOf(AgentSessionResponse::class)
        ->hasMore->toBeTrue()
        ->next->toBe('cursor_abc123');
});

test('as array accessible', function () {
    $result = AgentHistoryStoreSessionListResponse::from(agentHistoryStoreSessionListResource(), meta());

    expect($result['object'])
        ->toBe('page');
});

test('to array', function () {
    $result = AgentHistoryStoreSessionListResponse::from(agentHistoryStoreSessionListResource(), meta());

    expect($result->toArray())
        ->toBe(agentHistoryStoreSessionListResource());
});

test('fake', function () {
    $response = AgentHistoryStoreSessionListResponse::fake();

    expect($response)
        ->toBeInstanceOf(AgentHistoryStoreSessionListResponse::class)
        ->data->each->toBeInstanceOf(AgentSessionResponse::class);
});
