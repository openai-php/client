<?php

use OpenAI\Responses\Assistants\AssistantResponse;
use OpenAI\Responses\Assistants\AssistantResponseResponseFormat;
use OpenAI\Responses\Assistants\AssistantResponseToolCodeInterpreter;
use OpenAI\Responses\Assistants\AssistantResponseToolFileSearch;
use OpenAI\Responses\Assistants\AssistantResponseToolResources;
use OpenAI\Responses\Meta\MetaInformation;

test('from', function (): void {
    $result = AssistantResponse::from(assistantWithAllToolsResource(), meta());

    expect($result)
        ->id->toBe('asst_SMzoVX8XmCZEg1EbMHoAm8tc')
        ->object->toBe('assistant')
        ->createdAt->toBe(1699619403)
        ->name->toBe('Math Tutor')
        ->reasoningEffort->toBeNull()
        ->description->toBeNull()
        ->model->toBe('gpt-4')
        ->instructions->toBe('You are a personal math tutor.')
        ->tools->toBeArray()
        ->tools->{0}->toBeInstanceOf(AssistantResponseToolCodeInterpreter::class)
        ->toolResources->toBeInstanceOf(AssistantResponseToolResources::class)
        ->metadata->toBeArray()
        ->meta()->toBeInstanceOf(MetaInformation::class)
        ->temperature->toBe(0.7)
        ->topP->toBe(1.0)
        ->responseFormat->toBe('text');
});

test('from reasoning model', function (): void {
    $result = AssistantResponse::from(assistantReasoningModelResource(), meta());

    expect($result)
        ->id->toBe('asst_SMzoVX8XmCZEg1EbMHoAm8tc')
        ->reasoningEffort->toBe('high');
});

test('with file search', function (): void {
    $result = AssistantResponse::from(assistantWithToolResources(), meta());

    expect($result)
        ->id->toBe('asst_SMzoVX8XmCZEg1EbMHoAm8tc')
        ->object->toBe('assistant')
        ->createdAt->toBe(1699619403)
        ->name->toBe('Math Tutor')
        ->description->toBeNull()
        ->model->toBe('gpt-4')
        ->instructions->toBe('You are a personal math tutor.')
        ->tools->toBeArray()
        ->tools->{0}->toBeInstanceOf(AssistantResponseToolFileSearch::class)
        ->toolResources->toBeInstanceOf(AssistantResponseToolResources::class)
        ->metadata->toBeArray()
        ->meta()->toBeInstanceOf(MetaInformation::class)
        ->temperature->toBe(0.7)
        ->topP->toBe(1.0)
        ->responseFormat->toBe('text');
});

test('with code interpreter', function (): void {
    $result = AssistantResponse::from(assistantWithToolResources(), meta());

    expect($result)
        ->id->toBe('asst_SMzoVX8XmCZEg1EbMHoAm8tc')
        ->object->toBe('assistant')
        ->createdAt->toBe(1699619403)
        ->name->toBe('Math Tutor')
        ->description->toBeNull()
        ->model->toBe('gpt-4')
        ->instructions->toBe('You are a personal math tutor.')
        ->tools->toBeArray()
        ->tools->{0}->toBeInstanceOf(AssistantResponseToolFileSearch::class)
        ->toolResources->toBeInstanceOf(AssistantResponseToolResources::class)
        ->metadata->toBeArray()
        ->meta()->toBeInstanceOf(MetaInformation::class)
        ->temperature->toBe(0.7)
        ->topP->toBe(1.0)
        ->responseFormat->toBe('text');
});

test('with json object response format', function (): void {
    $result = AssistantResponse::from(assistantWithJsonObjectResponseFormat(), meta());

    expect($result)
        ->responseFormat->toBeInstanceOf(AssistantResponseResponseFormat::class);
});

test('as array accessible', function (): void {
    $result = AssistantResponse::from(assistantWithAllToolsResource(), meta());

    expect($result['id'])
        ->toBe('asst_SMzoVX8XmCZEg1EbMHoAm8tc');
});

test('to array', function (): void {
    $result = AssistantResponse::from(assistantWithAllToolsResource(), meta());

    expect($result->toArray())
        ->toBe(assistantWithAllToolsResource());
});

test('fake', function (): void {
    $response = AssistantResponse::fake();

    expect($response)
        ->id->toBe('asst_SMzoVX8XmCZEg1EbMHoAm8tc');
});

test('fake with override', function (): void {
    $response = AssistantResponse::fake([
        'id' => 'asst_1234',
        'metadata' => [
            'key' => 'value',
        ],
    ]);

    expect($response)
        ->id->toBe('asst_1234')
        ->metadata->toBeArray()
        ->metadata->key->toBe('value');
});
