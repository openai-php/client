<?php

use OpenAI\Responses\Responses\Tool\ClockTool;

test('from', function () {
    $response = ClockTool::from(toolClock());

    expect($response)
        ->toBeInstanceOf(ClockTool::class)
        ->type->toBe('clock');
});

test('as array accessible', function () {
    $response = ClockTool::from(toolClock());

    expect($response['type'])->toBe('clock');
});

test('to array', function () {
    $response = ClockTool::from(toolClock());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(toolClock());
});

test('fake', function () {
    $response = ClockTool::fake();

    expect($response)
        ->toBeInstanceOf(ClockTool::class)
        ->type->toBe('clock');
});
