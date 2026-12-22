<?php

use OpenAI\Responses\Threads\Runs\ThreadRunResponseToolChoice;
use OpenAI\Responses\Threads\Runs\ThreadRunResponseToolChoiceFunction;

test('from', function (): void {
    $result = ThreadRunResponseToolChoice::from(threadRunWithToolChoiceFunction()['tool_choice']);

    expect($result)
        ->type->toBe('function')
        ->function->toBeInstanceOf(ThreadRunResponseToolChoiceFunction::class);
});

test('as array accessible', function (): void {
    $result = ThreadRunResponseToolChoice::from(threadRunWithToolChoiceFunction()['tool_choice']);

    expect($result['type'])
        ->toBe('function');
});

test('to array', function (): void {
    $result = ThreadRunResponseToolChoice::from(threadRunWithToolChoiceFunction()['tool_choice']);

    expect($result->toArray())
        ->toBe(threadRunWithToolChoiceFunction()['tool_choice']);
});
