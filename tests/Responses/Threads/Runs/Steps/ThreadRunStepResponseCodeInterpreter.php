<?php

use OpenAI\Responses\Threads\Runs\Steps\ThreadRunStepResponseCodeInterpreter;
use OpenAI\Responses\Threads\Runs\Steps\ThreadRunStepResponseCodeInterpreterOutputImage;

test('from', function (): void {
    $result = ThreadRunStepResponseCodeInterpreter::from(threadRunStepWithCodeInterpreterOutputResource()['step_details']['tool_calls'][0]['code_interpreter']);
    expect($result)
        ->input->toBe('The input string.')
        ->outputs->toBeArray()
        ->outputs->{0}->toBeInstanceOf(ThreadRunStepResponseCodeInterpreterOutputImage::class);
});

test('as array accessible', function (): void {
    $result = ThreadRunStepResponseCodeInterpreter::from(threadRunStepWithCodeInterpreterOutputResource()['step_details']['tool_calls'][0]['code_interpreter']);

    expect($result['input'])
        ->toBe('The input string.');
});

test('to array', function (): void {
    $result = ThreadRunStepResponseCodeInterpreter::from(threadRunStepWithCodeInterpreterOutputResource()['step_details']['tool_calls'][0]['code_interpreter']);

    expect($result->toArray())
        ->toBe(threadRunStepWithCodeInterpreterOutputResource()['step_details']['tool_calls'][0]['code_interpreter']);
});
