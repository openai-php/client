<?php

use OpenAI\Responses\Chat\CreateStreamedResponseDelta;
use OpenAI\Responses\Chat\CreateStreamedResponseFunctionCall;
use OpenAI\Responses\Chat\CreateStreamedResponseToolCall;

test('from first chunk', function (): void {
    $result = CreateStreamedResponseDelta::from(chatCompletionStreamFirstChunk()['choices'][0]['delta']);

    expect($result)
        ->role->toBe('assistant')
        ->content->toBeNull();
});

test('from content chunk', function (): void {
    $result = CreateStreamedResponseDelta::from(chatCompletionStreamContentChunk()['choices'][0]['delta']);

    expect($result)
        ->role->toBeNull()
        ->content->toBe('Hello')
        ->functionCall->toBeNull();
});

test('from function call chunk', function (): void {
    $result = CreateStreamedResponseDelta::from(chatCompletionStreamFunctionCallChunk()['choices'][0]['delta']);

    expect($result)
        ->role->toBeNull()
        ->content->toBeNull()
        ->functionCall->toBeInstanceOf(CreateStreamedResponseFunctionCall::class);
});

test('from tool calls chunk', function (): void {
    $result = CreateStreamedResponseDelta::from(chatCompletionStreamToolCallsChunk()['choices'][0]['delta']);

    expect($result)
        ->role->toBeNull()
        ->content->toBeNull()
        ->toolCalls->toBeArray()
        ->toolCalls->toHaveCount(1)
        ->toolCalls->each->toBeInstanceOf(CreateStreamedResponseToolCall::class);
});

test('to array from first chunk', function (): void {
    $result = CreateStreamedResponseDelta::from(chatCompletionStreamFirstChunk()['choices'][0]['delta']);

    expect($result->toArray())
        ->toBe(chatCompletionStreamFirstChunk()['choices'][0]['delta']);
});

test('to array for a content chunk', function (): void {
    $result = CreateStreamedResponseDelta::from(chatCompletionStreamContentChunk()['choices'][0]['delta']);

    expect($result->toArray())
        ->toBe(chatCompletionStreamContentChunk()['choices'][0]['delta']);
});

test('to array for a function call chunk', function (): void {
    $result = CreateStreamedResponseDelta::from(chatCompletionStreamFunctionCallChunk()['choices'][0]['delta']);

    expect($result->toArray())
        ->toBe(chatCompletionStreamFunctionCallChunk()['choices'][0]['delta']);
});

test('to array for a tool calls chunk', function (): void {
    $result = CreateStreamedResponseDelta::from(chatCompletionStreamToolCallsChunk()['choices'][0]['delta']);

    expect($result->toArray())
        ->toBe(chatCompletionStreamToolCallsChunk()['choices'][0]['delta']);
});

test('to array for a tool calls chunk without tool id', function (): void {
    $data = chatCompletionStreamToolCallsChunk()['choices'][0]['delta'];
    unset($data['tool_calls'][0]['id']);

    $result = CreateStreamedResponseDelta::from($data);

    expect($result->toArray())
        ->toBe($data);
});

test('to array for a tool calls chunk without function name', function (): void {
    $data = chatCompletionStreamToolCallsChunk()['choices'][0]['delta'];
    unset($data['tool_calls'][0]['function']['name']);

    $result = CreateStreamedResponseDelta::from($data);

    expect($result->toArray())
        ->toBe($data);
});

test('from reasoning chunk', function (): void {
    $result = CreateStreamedResponseDelta::from(chatCompletionStreamReasoningChunk()['choices'][0]['delta']);

    expect($result)
        ->role->toBeNull()
        ->content->toBeNull()
        ->reasoningContent->toBe('Hello world');
});

test('to array for a reasoning chunk', function (): void {
    $result = CreateStreamedResponseDelta::from(chatCompletionStreamReasoningChunk()['choices'][0]['delta']);

    expect($result->toArray())
        ->toBe(chatCompletionStreamReasoningChunk()['choices'][0]['delta']);
});

test('from reasoning_content chunk', function (): void {
    $result = CreateStreamedResponseDelta::from(['reasoning_content' => 'Hello world']);

    expect($result)
        ->role->toBeNull()
        ->content->toBeNull()
        ->reasoningContent->toBe('Hello world');
});

test('reasoning wins over reasoning_content when both are sent', function (): void {
    $result = CreateStreamedResponseDelta::from(['reasoning' => 'a', 'reasoning_content' => 'b']);

    expect($result->reasoningContent)->toBe('a');
});

test('from refusal chunk', function (): void {
    $delta = ['refusal' => "I'm sorry"];
    $result = CreateStreamedResponseDelta::from($delta);

    expect($result)
        ->content->toBeNull()
        ->refusal->toBe("I'm sorry")
        ->and($result->toArray())->toBe($delta);
});

test('refusal is null when absent or null', function (): void {
    expect(CreateStreamedResponseDelta::from(['content' => 'Hi'])->refusal)->toBeNull()
        ->and(CreateStreamedResponseDelta::from(['content' => 'Hi', 'refusal' => null])->toArray())->toBe(['content' => 'Hi']);
});
