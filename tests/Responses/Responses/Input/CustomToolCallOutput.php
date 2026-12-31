<?php

use OpenAI\Responses\Responses\Input\CustomToolCallOutput;
use OpenAI\Responses\Responses\Input\FunctionToolCallOutputImage;
use OpenAI\Responses\Responses\Input\FunctionToolCallOutputText;

test('from', function () {
    $response = CustomToolCallOutput::from(customToolCallOutputItem());

    expect($response)
        ->toBeInstanceOf(CustomToolCallOutput::class)
        ->type->toBe('custom_tool_call_output')
        ->id->toBe('cto_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->callId->toBe('call_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->output->toBe('custom-output')
        ->caller->callerId->toBe('call_prog_123');
});

it('is array accessible', function () {
    $response = CustomToolCallOutput::from(customToolCallOutputItem());

    expect($response['output'])->toBe('custom-output');
});

it('to array', function () {
    $response = CustomToolCallOutput::from(customToolCallOutputItem());

    expect($response->toArray())
        ->toBe(customToolCallOutputItem());
});

test('from with structured output', function () {
    $response = CustomToolCallOutput::from(customToolCallOutputItemWithStructuredOutput());

    expect($response)
        ->toBeInstanceOf(CustomToolCallOutput::class)
        ->output->toBeArray()->toHaveCount(2)
        ->caller->toBeNull();

    expect($response->output[0])
        ->toBeInstanceOf(FunctionToolCallOutputText::class)
        ->text->toBe('Screenshot of the page.');

    expect($response->output[1])
        ->toBeInstanceOf(FunctionToolCallOutputImage::class)
        ->fileId->toBe('file_123');
});

it('to array with structured output', function () {
    $response = CustomToolCallOutput::from(customToolCallOutputItemWithStructuredOutput());

    expect($response->toArray())->toBe(customToolCallOutputItemWithStructuredOutput());
});
