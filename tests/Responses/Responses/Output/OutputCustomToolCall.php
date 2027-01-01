<?php

use OpenAI\Responses\Responses\Output\OutputCustomToolCall;

it('can parse custom tool call output', function () {
    $response = OutputCustomToolCall::from(outputCustomToolCall());

    expect($response)
        ->toBeInstanceOf(OutputCustomToolCall::class)
        ->type->toBe('custom_tool_call')
        ->callId->toBe('call_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->input->toBe('ls -l')
        ->name->toBe('my_custom_tool')
        ->id->toBe('ct_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->caller->callerId->toBe('call_prog_123');

    expect($response->toArray())->toBe(outputCustomToolCall());
});

test('round trips the optional async field', function (array $async) {
    $attributes = outputCustomToolCall() + $async;
    $response = OutputCustomToolCall::from($attributes);

    expect($response->toArray())->toBe($attributes)
        ->and($response->async)->toBe($async['async'] ?? null);
})->with([
    'true' => [['async' => true]],
    'false' => [['async' => false]],
    'absent' => [[]],
]);
