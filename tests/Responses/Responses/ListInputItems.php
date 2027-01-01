<?php

use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\Responses\Input\ApplyPatchToolCallOutput;
use OpenAI\Responses\Responses\Input\CustomToolCallOutput;
use OpenAI\Responses\Responses\Input\FunctionToolCallOutput;
use OpenAI\Responses\Responses\Input\InputMessageContentInputAudio;
use OpenAI\Responses\Responses\Input\InputMessageContentInputVideoReference;
use OpenAI\Responses\Responses\ListInputItems;
use OpenAI\Responses\Responses\Output\OutputAdditionalTools;
use OpenAI\Responses\Responses\Output\OutputApplyPatchToolCall;
use OpenAI\Responses\Responses\Output\OutputClockCall;
use OpenAI\Responses\Responses\Output\OutputClockCallOutput;
use OpenAI\Responses\Responses\Output\OutputCompaction;
use OpenAI\Responses\Responses\Output\OutputConfigurationUpdate;
use OpenAI\Responses\Responses\Output\OutputCurrentTimeReminder;
use OpenAI\Responses\Responses\Output\OutputProgram;
use OpenAI\Responses\Responses\Output\OutputProgramOutput;
use OpenAI\Responses\Responses\Output\OutputReasoningDeadline;
use OpenAI\Responses\Responses\Output\OutputShellCall;
use OpenAI\Responses\Responses\Output\OutputShellCallOutput;
use OpenAI\Responses\Responses\Output\OutputToolSearchCall;
use OpenAI\Responses\Responses\Output\OutputToolSearchOutput;
use OpenAI\Responses\Responses\Output\OutputVideoMetadataCall;
use OpenAI\Responses\Responses\Output\OutputVideoMetadataCallOutput;
use OpenAI\Responses\Responses\Output\OutputVideoReadCall;
use OpenAI\Responses\Responses\Output\OutputVideoReadCallOutput;
use OpenAI\Testing\Responses\Fixtures\Responses\Output\OutputAdditionalToolsFixture;
use OpenAI\Testing\Responses\Fixtures\Responses\Output\OutputConfigurationUpdateFixture;
use OpenAI\Testing\Responses\Fixtures\Responses\Output\OutputShellCallFixture;
use OpenAI\Testing\Responses\Fixtures\Responses\Output\OutputShellCallOutputFixture;

test('from', function () {
    $result = ListInputItems::from(listInputItemsResource(), meta());

    expect($result)
        ->toBeInstanceOf(ListInputItems::class)
        ->object->toBe('list')
        ->data->toBeArray()
        ->data->toHaveCount(19)
        ->firstId->toBe('msg_67ccf190ca3881909d433c50b1f6357e087bb177ab789d5c')
        ->lastId->toBe('msg_67ccf190ca3881909d433c50b1f6357e087bb177ab789d5c')
        ->hasMore->toBeFalse()
        ->meta()->toBeInstanceOf(MetaInformation::class);

    expect($result->data)
        ->{13}->toBeInstanceOf(OutputProgram::class)
        ->{14}->toBeInstanceOf(OutputProgramOutput::class)
        ->{15}->toBeInstanceOf(FunctionToolCallOutput::class)
        ->{15}->caller->callerId->toBe('call_prog_123')
        ->{16}->toBeInstanceOf(CustomToolCallOutput::class)
        ->{16}->caller->callerId->toBe('call_prog_123')
        ->{17}->toBeInstanceOf(OutputApplyPatchToolCall::class)
        ->{18}->toBeInstanceOf(ApplyPatchToolCallOutput::class);
});

test('from a message with a file url and an image file id', function () {
    $attributes = listInputItemsResource();
    $attributes['data'] = [inputMessage()];
    $attributes['data'][0]['content'] = [
        ['type' => 'input_file', 'file_url' => 'https://example.com/file.pdf'],
        ['type' => 'input_image', 'detail' => 'auto', 'file_id' => 'file_abc'],
    ];

    $result = ListInputItems::from($attributes, meta());

    expect($result->data[0]->content[0]->fileUrl)->toBe('https://example.com/file.pdf');
    expect($result->data[0]->content[1]->fileId)->toBe('file_abc');
});

test('as array accessible', function () {
    $result = ListInputItems::from(listInputItemsResource(), meta());

    expect($result['object'])->toBe('list');
});

test('to array', function () {
    $result = ListInputItems::from(listInputItemsResource(), meta());

    expect($result->toArray())
        ->toBeArray()
        ->toBe(listInputItemsResource());
});

test('fake', function () {
    $response = ListInputItems::fake();

    expect($response)
        ->object->toBe('list')
        ->firstId->toBe('msg_67ccf190ca3881909d433c50b1f6357e087bb177ab789d5c')
        ->hasMore->toBeFalse();
});

test('fake with override', function () {
    $response = ListInputItems::fake([
        'object' => 'custom_list',
        'first_id' => 'msg_1234',
        'has_more' => true,
    ]);

    expect($response)
        ->object->toBe('custom_list')
        ->firstId->toBe('msg_1234')
        ->hasMore->toBeTrue();
});

test('lists and serializes stored shell calls and outputs', function () {
    $attributes = listInputItemsResource();
    $attributes['data'] = [
        OutputShellCallFixture::ATTRIBUTES,
        OutputShellCallOutputFixture::ATTRIBUTES,
    ];

    $response = ListInputItems::from($attributes, meta());

    expect($response->data[0])->toBeInstanceOf(OutputShellCall::class);
    expect($response->data[1])->toBeInstanceOf(OutputShellCallOutput::class);
    expect($response->toArray()['data'])->toEqual($attributes['data']);
});

test('lists compaction and tool search items', function () {
    $attributes = listInputItemsResource();
    $attributes['data'] = [outputToolSearchCall(), outputToolSearchOutput(), outputCompaction()];

    $response = ListInputItems::from($attributes, meta());

    expect($response->data[0])->toBeInstanceOf(OutputToolSearchCall::class);
    expect($response->data[1])->toBeInstanceOf(OutputToolSearchOutput::class);
    expect($response->data[2])->toBeInstanceOf(OutputCompaction::class);
    expect($response->toArray()['data'])->toEqual($attributes['data']);
});

test('lists clock call items', function () {
    $attributes = listInputItemsResource();
    $attributes['data'] = [outputClockCall(), outputClockCallOutput(), outputReasoningDeadline(), outputCurrentTimeReminder()];

    $response = ListInputItems::from($attributes, meta());

    expect($response->data[0])->toBeInstanceOf(OutputClockCall::class);
    expect($response->data[1])->toBeInstanceOf(OutputClockCallOutput::class);
    expect($response->data[2])->toBeInstanceOf(OutputReasoningDeadline::class);
    expect($response->data[3])->toBeInstanceOf(OutputCurrentTimeReminder::class);
    expect($response->toArray()['data'])->toEqual($attributes['data']);
});

test('lists video call items', function () {
    $attributes = listInputItemsResource();
    $attributes['data'] = [outputVideoMetadataCall(), outputVideoMetadataCallOutput(), outputVideoReadCall(), outputVideoReadCallOutput()];

    $response = ListInputItems::from($attributes, meta());

    expect($response->data[0])->toBeInstanceOf(OutputVideoMetadataCall::class);
    expect($response->data[1])->toBeInstanceOf(OutputVideoMetadataCallOutput::class);
    expect($response->data[2])->toBeInstanceOf(OutputVideoReadCall::class);
    expect($response->data[3])->toBeInstanceOf(OutputVideoReadCallOutput::class);
    expect($response->toArray()['data'])->toEqual($attributes['data']);
});

test('lists messages with video and audio input', function () {
    $attributes = listInputItemsResource();
    $attributes['data'] = [inputMessageWithMedia()];

    $response = ListInputItems::from($attributes, meta());

    expect($response->data[0]->content[0])->toBeInstanceOf(InputMessageContentInputVideoReference::class)
        ->fileId->toBe('file-abc123')
        ->and($response->data[0]->content[1])->toBeInstanceOf(InputMessageContentInputAudio::class)
        ->format->sampleRate->toBe(24000)
        ->and($response->toArray()['data'])->toEqual($attributes['data']);
});

test('lists additional tools items', function () {
    $attributes = listInputItemsResource();
    $attributes['data'] = [OutputAdditionalToolsFixture::ATTRIBUTES];

    $response = ListInputItems::from($attributes, meta());

    expect($response->data[0])->toBeInstanceOf(OutputAdditionalTools::class);
    expect($response->toArray()['data'])->toBe($attributes['data']);
});

test('lists configuration update items', function () {
    $attributes = listInputItemsResource();
    $attributes['data'] = [OutputConfigurationUpdateFixture::ATTRIBUTES];

    $response = ListInputItems::from($attributes, meta());

    expect($response->data[0])->toBeInstanceOf(OutputConfigurationUpdate::class);
    expect($response->toArray()['data'])->toBe($attributes['data']);
});
