<?php

use OpenAI\Responses\Responses\Output\OutputClockCall;

test('from', function () {
    $response = OutputClockCall::from(outputClockCall());

    expect($response)
        ->toBeInstanceOf(OutputClockCall::class)
        ->type->toBe('clock_call')
        ->id->toBe('cc_123')
        ->callId->toBe('call_clock_123');
});

test('as array accessible', function () {
    $response = OutputClockCall::from(outputClockCall());

    expect($response['call_id'])->toBe('call_clock_123');
});

test('to array', function () {
    $response = OutputClockCall::from(outputClockCall());

    expect($response->toArray())
        ->toBe(outputClockCall());
});
