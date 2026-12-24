<?php

use OpenAI\Responses\Responses\Output\OutputReasoningDeadline;

test('from', function () {
    $response = OutputReasoningDeadline::from(outputReasoningDeadline());

    expect($response)
        ->toBeInstanceOf(OutputReasoningDeadline::class)
        ->type->toBe('reasoning_deadline')
        ->id->toBe('rd_123')
        ->deadline->toBe('2026-12-25T05:30:00Z')
        ->reason->toBe('activated');
});

test('as array accessible', function () {
    $response = OutputReasoningDeadline::from(outputReasoningDeadline());

    expect($response['deadline'])->toBe(outputReasoningDeadline()['deadline']);
});

test('to array', function () {
    $response = OutputReasoningDeadline::from(outputReasoningDeadline());

    expect($response->toArray())
        ->toBe(outputReasoningDeadline());
});
