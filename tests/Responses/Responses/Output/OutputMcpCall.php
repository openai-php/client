<?php

use OpenAI\Responses\Responses\GenericResponseError;
use OpenAI\Responses\Responses\McpGenericResponseError;
use OpenAI\Responses\Responses\Output\OutputMcpCall;

test('from', function () {
    $response = OutputMcpCall::from(outputMcpCall());

    expect($response)
        ->toBeInstanceOf(OutputMcpCall::class)
        ->id->toBe('fs_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->serverLabel->toBe('server-name')
        ->name->toBe('Name')
        ->arguments->toBe('')
        ->type->toBe('mcp_call')
        ->approvalRequestId->toBeNull()
        ->error->toBeNull()
        ->output->toBeNull()
        ->status->toBeNull();
});

test('from with status', function (string $status) {
    $payload = [
        ...outputMcpCall(),
        'status' => $status,
    ];

    $response = OutputMcpCall::from($payload);

    expect($response)
        ->toBeInstanceOf(OutputMcpCall::class)
        ->status->toBe($status)
        ->and($response->toArray())
        ->toBe($payload);
})->with(['in_progress', 'completed', 'incomplete', 'calling', 'failed']);

test('from without optional keys', function () {
    $attributes = outputMcpCall();

    unset($attributes['approval_request_id'], $attributes['output']);

    set_error_handler(static fn (int $errno, string $errstr): bool => throw new ErrorException($errstr), E_WARNING);

    try {
        $response = OutputMcpCall::from($attributes);
    } finally {
        restore_error_handler();
    }

    expect($response)
        ->toBeInstanceOf(OutputMcpCall::class)
        ->approvalRequestId->toBeNull()
        ->output->toBeNull()
        ->status->toBeNull()
        ->and($response->toArray())
        ->not->toHaveKey('status');
});

test('from error as http object', function () {
    $response = OutputMcpCall::from(outputMcpErrorCallObject());

    expect($response)
        ->toBeInstanceOf(OutputMcpCall::class)
        ->error->toBeInstanceOf(GenericResponseError::class)
        ->and($response->error)
        ->code->toBe('401')
        ->message->toBe('Unauthorized')
        ->type->toBe('http_error');
});

test('from error with type', function (string $errorType, int $code, string $message) {
    $payload = outputMcpErrorCallObject();
    $payload['error'] = [
        'type' => $errorType,
        'code' => $code,
        'message' => $message,
    ];

    $response = OutputMcpCall::from($payload);

    expect($response)
        ->toBeInstanceOf(OutputMcpCall::class)
        ->error->toBeInstanceOf(GenericResponseError::class)
        ->and($response->error)
        ->code->toBe((string) $code)
        ->message->toBe($message)
        ->type->toBe($errorType)
        ->and($response->toArray()['error'])
        ->toBe([
            'code' => (string) $code,
            'message' => $message,
            'type' => $errorType,
        ]);
})->with([
    'http error' => ['http_error', 401, 'Unauthorized'],
    'mcp protocol error' => ['mcp_protocol_error', -32602, 'Invalid params'],
]);

test('from error as string', function () {
    $response = OutputMcpCall::from(outputMcpErrorCallString());

    expect($response)
        ->toBeInstanceOf(OutputMcpCall::class)
        ->error->toBeInstanceOf(GenericResponseError::class)
        ->and($response->error)
        ->code->toBe('unknown_error')
        ->message->toBe('Missing or invalid authorization token.')
        ->type->toBeNull()
        ->and($response->toArray()['error'])
        ->toBe([
            'code' => 'unknown_error',
            'message' => 'Missing or invalid authorization token.',
        ]);
});

test('from error as mcp tool execution error', function () {
    $response = OutputMcpCall::from(outputMcpErrorCallToolExecution());

    expect($response)
        ->toBeInstanceOf(OutputMcpCall::class)
        ->id->toBe('mcp_68ae0539ede081a096e9cc4526aadc8200b5e200d643ebad')
        ->type->toBe('mcp_call')
        ->approvalRequestId->toBeNull()
        ->arguments->toBe('{"value":"test"}')
        ->name->toBe('deploy-html')
        ->output->toBeNull()
        ->serverLabel->toBe('deploy-html')
        ->error->toBeInstanceOf(McpGenericResponseError::class)
        ->and($response->error)
        ->type->toBe('mcp_tool_execution_error')
        ->content->toBeArray();
});

test('as array accessible', function () {
    $response = OutputMcpCall::from(outputMcpCall());

    expect($response['id'])->toBe('fs_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c');
});

test('to array', function () {
    $response = OutputMcpCall::from(outputMcpCall());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(outputMcpCall());
});
