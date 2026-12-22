<?php

use OpenAI\Responses\Completions\CreateResponseChoice;
use OpenAI\Responses\Completions\CreateResponseChoiceLogprobs;

test('from', function (): void {
    $result = CreateResponseChoice::from(completion()['choices'][0]);

    expect($result)
        ->text->toBe("el, she elaborates more on the Corruptor's role, suggesting K")
        ->index->toBe(0)
        ->logprobs->toBe(null)
        ->finishReason->toBeIn(['length', null]);
});

test('from with missing logprobs', function (): void {
    $payload = completion()['choices'][0];
    unset($payload['logprobs']);
    $result = CreateResponseChoice::from($payload);

    expect($result)
        ->text->toBe("el, she elaborates more on the Corruptor's role, suggesting K")
        ->index->toBe(0)
        ->logprobs->toBeNull()
        ->finishReason->toBeIn(['length', null]);
});

test('to array', function (): void {
    $result = CreateResponseChoice::from(completion()['choices'][0]);

    expect($result->toArray())
        ->toBe(completion()['choices'][0]);
});

test('from with logprobs', function (): void {
    $result = CreateResponseChoice::from(completionWithLogprobs()['choices'][0]);

    expect($result)
        ->text->toBe('PHP is')
        ->index->toBe(0)
        ->logprobs->toBeInstanceOf(CreateResponseChoiceLogprobs::class)
        ->finishReason->toBeIn(['length', null]);
});

test('to array with logprobs', function (): void {
    $result = CreateResponseChoice::from(completionWithLogprobs()['choices'][0]);

    expect($result->toArray())
        ->toBe(completionWithLogprobs()['choices'][0]);
});
