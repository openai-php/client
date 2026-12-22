<?php

use OpenAI\Responses\Assistants\AssistantResponseToolFileSearch;

test('from', function (): void {
    $result = AssistantResponseToolFileSearch::from(assistantWithToolResources()['tools'][0]);

    expect($result)
        ->type->toBe('file_search');
});

test('as array accessible', function (): void {
    $result = AssistantResponseToolFileSearch::from(assistantWithToolResources()['tools'][0]);

    expect($result['type'])
        ->toBe('file_search');
});

test('to array', function (): void {
    $result = AssistantResponseToolFileSearch::from(assistantWithToolResources()['tools'][0]);

    expect($result->toArray())
        ->toBe(assistantWithToolResources()['tools'][0]);
});
