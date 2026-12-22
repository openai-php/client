<?php

use OpenAI\Responses\Responses\Output\CodeInterpreter\CodeImageOutput;
use OpenAI\Responses\Responses\Output\OutputCodeInterpreterToolCall;

test('from', function (): void {
    $response = OutputCodeInterpreterToolCall::from(outputCodeInterpreterToolCall());

    expect($response)
        ->toBeInstanceOf(OutputCodeInterpreterToolCall::class)
        ->id->toBe('ci_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->status->toBe('completed')
        ->type->toBe('code_interpreter_call')
        ->code->toBe('print("Hello, World!")')
        ->containerId->toBe('container_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->outputs->toBeArray()
        ->outputs->toHaveCount(2);
});

test('as array accessible', function (): void {
    $response = OutputCodeInterpreterToolCall::from(outputCodeInterpreterToolCall());

    expect($response['id'])->toBe('ci_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c');
});

test('to array', function (): void {
    $response = OutputCodeInterpreterToolCall::from(outputCodeInterpreterToolCall());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(outputCodeInterpreterToolCall());
});

test('from with image output', function (): void {
    $payload = outputCodeInterpreterToolCall();
    $payload['outputs'] = [
        [
            'type' => 'image',
            'url' => 'https://example.com/plot.png',
        ],
    ];

    $response = OutputCodeInterpreterToolCall::from($payload);

    expect($response->outputs[0])
        ->toBeInstanceOf(CodeImageOutput::class)
        ->type->toBe('image')
        ->url->toBe('https://example.com/plot.png');

    expect($response->toArray())->toBe($payload);
});

test('from with null code', function (): void {
    $payload = outputCodeInterpreterToolCall();
    $payload['code'] = null;

    $response = OutputCodeInterpreterToolCall::from($payload);

    expect($response->code)->toBeNull();

    expect($response->toArray())->toBe($payload);
});
