<?php

use OpenAI\Responses\Responses\Input\FunctionToolCallOutput;
use OpenAI\Responses\Responses\Input\FunctionToolCallOutputFile;
use OpenAI\Responses\Responses\Input\FunctionToolCallOutputImage;
use OpenAI\Responses\Responses\Input\FunctionToolCallOutputText;
use OpenAI\Responses\Responses\Input\InputMessageContentInputAudio;

test('from', function () {
    $response = FunctionToolCallOutput::from(functionToolCallOutputItem());

    expect($response)
        ->toBeInstanceOf(FunctionToolCallOutput::class)
        ->type->toBe('function_call_output')
        ->callId->toBe('call_inventory_123')
        ->caller->callerId->toBe('call_prog_123');
});

it('to array', function () {
    $response = FunctionToolCallOutput::from(functionToolCallOutputItem());

    expect($response->toArray())->toBe(functionToolCallOutputItem());
});

test('from with structured output', function () {
    $response = FunctionToolCallOutput::from(functionToolCallOutputItemWithStructuredOutput());

    expect($response)
        ->toBeInstanceOf(FunctionToolCallOutput::class)
        ->output->toBeArray()->toHaveCount(4)
        ->caller->toBeNull();

    expect($response->output[0])
        ->toBeInstanceOf(FunctionToolCallOutputText::class)
        ->type->toBe('input_text')
        ->text->toBe('Inventory report attached.');

    expect($response->output[1])
        ->toBeInstanceOf(FunctionToolCallOutputImage::class)
        ->type->toBe('input_image')
        ->detail->toBe('auto')
        ->imageUrl->toBe('https://example.com/inventory.png')
        ->fileId->toBeNull();

    expect($response->output[2])
        ->toBeInstanceOf(FunctionToolCallOutputFile::class)
        ->type->toBe('input_file')
        ->fileId->toBe('file_123')
        ->filename->toBe('inventory.pdf')
        ->detail->toBe('high')
        ->fileData->toBeNull()
        ->fileUrl->toBeNull();

    expect($response->output[3])
        ->toBeInstanceOf(InputMessageContentInputAudio::class)
        ->type->toBe('input_audio')
        ->fileId->toBe('file_456')
        ->audioUrl->toBeNull()
        ->format->sampleRate->toBe(24000);
});

it('to array with structured output', function () {
    $response = FunctionToolCallOutput::from(functionToolCallOutputItemWithStructuredOutput());

    expect($response->toArray())->toBe(functionToolCallOutputItemWithStructuredOutput());
});
