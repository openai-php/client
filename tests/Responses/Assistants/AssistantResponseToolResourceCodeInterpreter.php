<?php

use OpenAI\Responses\Assistants\AssistantResponseToolResourceCodeInterpreter;

test('from', function (): void {
    $result = AssistantResponseToolResourceCodeInterpreter::from(assistantWithToolResources()['tool_resources']['code_interpreter']);

    expect($result)
        ->fileIds->toBeArray()->toHaveLength(1);
});

test('as array accessible', function (): void {
    $result = AssistantResponseToolResourceCodeInterpreter::from(assistantWithToolResources()['tool_resources']['code_interpreter']);

    expect($result['file_ids'])
        ->toBeArray()->toHaveLength(1);
});

test('to array', function (): void {
    $result = AssistantResponseToolResourceCodeInterpreter::from(assistantWithToolResources()['tool_resources']['code_interpreter']);

    expect($result->toArray())
        ->toBe(assistantWithToolResources()['tool_resources']['code_interpreter']);
});
