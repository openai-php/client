<?php

use OpenAI\Responses\Responses\Output\OutputClockCallOutput;

test('from', function () {
    $response = OutputClockCallOutput::from(outputClockCallOutput());

    expect($response)
        ->toBeInstanceOf(OutputClockCallOutput::class)
        ->type->toBe('clock_call_output')
        ->id->toBe('cco_123')
        ->callId->toBe('call_clock_123')
        ->output->toBe('2026-12-24T05:30:00Z');
});

test('as array accessible', function () {
    $response = OutputClockCallOutput::from(outputClockCallOutput());

    expect($response['output'])->toBe(outputClockCallOutput()['output']);
});

test('to array', function () {
    $response = OutputClockCallOutput::from(outputClockCallOutput());

    expect($response->toArray())
        ->toBe(outputClockCallOutput());
});
