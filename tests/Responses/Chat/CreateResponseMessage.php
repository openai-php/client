<?php

use OpenAI\Responses\Chat\CreateResponseChoiceAnnotations;
use OpenAI\Responses\Chat\CreateResponseFunctionCall;
use OpenAI\Responses\Chat\CreateResponseMessage;
use OpenAI\Responses\Chat\CreateResponseToolCall;

test('from', function (): void {
    $result = CreateResponseMessage::from(chatCompletion()['choices'][0]['message']);

    expect($result)
        ->role->toBe('assistant')
        ->content->toBe("\n\nHello there, how may I assist you today?")
        ->annotations->toBeArray()
        ->functionCall->toBeNull();
});

test('from function response', function (): void {
    $result = CreateResponseMessage::from(chatCompletionWithFunction()['choices'][0]['message']);

    expect($result)
        ->role->toBe('assistant')
        ->content->toBeNull()
        ->annotations->toBeArray()
        ->functionCall->toBeInstanceOf(CreateResponseFunctionCall::class);
});

test('from tool calls response', function (): void {
    $result = CreateResponseMessage::from(chatCompletionWithToolCalls()['choices'][0]['message']);

    expect($result)
        ->role->toBe('assistant')
        ->content->toBeNull()
        ->toolCalls->toBeArray()
        ->toolCalls->toHaveCount(1)
        ->toolCalls->each->toBeInstanceOf(CreateResponseToolCall::class)
        ->and($result->toolCalls[0])
        ->extraContent->toBeNull();
});

test('from tool calls response with extra content', function (): void {
    $result = CreateResponseMessage::from(chatCompletionWithToolCallsAndExtraContent()['choices'][0]['message']);

    expect($result)
        ->role->toBe('assistant')
        ->content->toBeNull()
        ->toolCalls->toBeArray()
        ->toolCalls->toHaveCount(1)
        ->toolCalls->each->toBeInstanceOf(CreateResponseToolCall::class)
        ->and($result->toolCalls[0])
        ->extraContent->toBeArray()
        ->extraContent->toHaveCount(1)
        ->extraContent->toHaveKey('google')
        ->extraContent->google->toHaveKey('thought_signature')
        ->extraContent->google->thought_signature->toBe('trlgKnhMpYSC7CFXKw3CceUZ');
});

test('from annotations response', function (): void {
    $result = CreateResponseMessage::from(chatCompletionWithAnnotations()['choices'][0]['message']);

    expect($result)
        ->role->toBe('assistant')
        ->content->toBe('Hello World')
        ->annotations->toBeArray()
        ->annotations->toHaveCount(1)
        ->annotations->each->toBeInstanceOf(CreateResponseChoiceAnnotations::class);
});

test('from function response without content', function (): void {
    $result = CreateResponseMessage::from(chatCompletionMessageWithFunctionAndNoContent());

    expect($result)
        ->role->toBe('assistant')
        ->content->toBeNull()
        ->functionCall->toBeInstanceOf(CreateResponseFunctionCall::class);
});

test('from reasoning', function (): void {
    $result = CreateResponseMessage::from(chatCompletionReasoningContent()['choices'][0]['message']);

    expect($result)
        ->role->toBe('assistant')
        ->reasoningContent->toBe('Hello world')
        ->annotations->toBeArray()
        ->functionCall->toBeNull();
});

test('to array', function (): void {
    $result = CreateResponseMessage::from(chatCompletionReasoningContent()['choices'][0]['message']);

    expect($result->toArray())
        ->toBe(chatCompletionReasoningContent()['choices'][0]['message']);
});

test('to array from reasoning', function (): void {
    $result = CreateResponseMessage::from(chatCompletion()['choices'][0]['message']);

    expect($result->toArray())
        ->toBe(chatCompletion()['choices'][0]['message']);
});

test('to array from function response', function (): void {
    $result = CreateResponseMessage::from(chatCompletionWithFunction()['choices'][0]['message']);

    expect($result->toArray())
        ->toBe(chatCompletionWithFunction()['choices'][0]['message']);
});

test('to array from tool calls response', function (): void {
    $result = CreateResponseMessage::from(chatCompletionWithToolCalls()['choices'][0]['message']);

    expect($result->toArray())
        ->toBe(chatCompletionWithToolCalls()['choices'][0]['message']);
});

test('to array from tool calls response with extra content', function (): void {
    $result = CreateResponseMessage::from(chatCompletionWithToolCallsAndExtraContent()['choices'][0]['message']);

    expect($result->toArray())
        ->toBe(chatCompletionWithToolCallsAndExtraContent()['choices'][0]['message']);
});

test('to array from annotations response', function (): void {
    $result = CreateResponseMessage::from(chatCompletionWithAnnotations()['choices'][0]['message']);

    expect($result->toArray())
        ->toBe(chatCompletionWithAnnotations()['choices'][0]['message']);
});

test('from refusal', function (): void {
    $message = ['role' => 'assistant', 'content' => null, 'refusal' => "I'm sorry, I can't help with that."];
    $result = CreateResponseMessage::from($message);

    expect($result)
        ->content->toBeNull()
        ->refusal->toBe("I'm sorry, I can't help with that.")
        ->and($result->toArray())->toBe($message);
});

test('refusal is null when absent', function (): void {
    expect(CreateResponseMessage::from(chatCompletion()['choices'][0]['message'])->refusal)->toBeNull();
});

test('from reasoning aliases', function (array $reasoning, ?string $expected): void {
    $result = CreateResponseMessage::from([
        'role' => 'assistant',
        'content' => null,
        ...$reasoning,
    ]);

    expect($result->reasoningContent)->toBe($expected);
    expect($result->toArray())->toBe($expected === null
        ? ['role' => 'assistant', 'content' => null]
        : ['role' => 'assistant', 'content' => null, 'reasoning_content' => $expected]);
})->with([
    'reasoning only' => [['reasoning' => 'Thinking'], 'Thinking'],
    'existing key wins' => [['reasoning_content' => 'Existing', 'reasoning' => 'Alias'], 'Existing'],
    'null existing key' => [['reasoning_content' => null, 'reasoning' => 'Alias'], 'Alias'],
    'empty existing key' => [['reasoning_content' => '', 'reasoning' => 'Alias'], ''],
    'neither key' => [[], null],
]);
