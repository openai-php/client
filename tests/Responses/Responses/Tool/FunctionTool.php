<?php

use OpenAI\Responses\Responses\Tool\FunctionTool;

test('from with programmatic tool calling fields', function () {
    $response = FunctionTool::from(toolFunctionProgrammatic());

    expect($response)
        ->toBeInstanceOf(FunctionTool::class)
        ->allowedCallers->toBe(['programmatic'])
        ->outputSchema->toBe(toolFunctionProgrammatic()['output_schema']);
});

test('to array with programmatic tool calling fields', function () {
    $response = FunctionTool::from(toolFunctionProgrammatic());

    expect($response->toArray())
        ->toBe(toolFunctionProgrammatic());
});

test('from without parameters and strict', function () {
    $attributes = [
        'name' => 'get_time',
        'parameters' => null,
        'strict' => null,
        'type' => 'function',
        'description' => null,
    ];

    $response = FunctionTool::from($attributes);

    expect($response)
        ->parameters->toBeNull()
        ->strict->toBeNull();
    expect($response->toArray())->toBe($attributes);
});
