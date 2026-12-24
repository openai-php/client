<?php

use OpenAI\Responses\Responses\Output\OutputCurrentTimeReminder;

test('from', function () {
    $response = OutputCurrentTimeReminder::from(outputCurrentTimeReminder());

    expect($response)
        ->toBeInstanceOf(OutputCurrentTimeReminder::class)
        ->type->toBe('current_time_reminder')
        ->id->toBe('ctr_123')
        ->currentTime->toBe('2026-12-24T05:30:00Z');
});

test('as array accessible', function () {
    $response = OutputCurrentTimeReminder::from(outputCurrentTimeReminder());

    expect($response['current_time'])->toBe(outputCurrentTimeReminder()['current_time']);
});

test('to array', function () {
    $response = OutputCurrentTimeReminder::from(outputCurrentTimeReminder());

    expect($response->toArray())
        ->toBe(outputCurrentTimeReminder());
});
