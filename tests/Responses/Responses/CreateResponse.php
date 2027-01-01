<?php

use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\Responses\CreateResponse;
use OpenAI\Responses\Responses\CreateResponseFormat;
use OpenAI\Responses\Responses\CreateResponsePromptCacheDiagnostics;
use OpenAI\Responses\Responses\CreateResponsePromptCacheOptions;
use OpenAI\Responses\Responses\CreateResponseReasoning;
use OpenAI\Responses\Responses\CreateResponseToolUsage;
use OpenAI\Responses\Responses\CreateResponseUsage;
use OpenAI\Responses\Responses\Output\ComputerAction\OutputComputerActionScreenshot;
use OpenAI\Responses\Responses\Output\OutputAdditionalTools;
use OpenAI\Responses\Responses\Output\OutputClockCall;
use OpenAI\Responses\Responses\Output\OutputClockCallOutput;
use OpenAI\Responses\Responses\Output\OutputComputerToolCall;
use OpenAI\Responses\Responses\Output\OutputConfigurationUpdate;
use OpenAI\Responses\Responses\Output\OutputCurrentTimeReminder;
use OpenAI\Responses\Responses\Output\OutputFunctionToolCall;
use OpenAI\Responses\Responses\Output\OutputProgram;
use OpenAI\Responses\Responses\Output\OutputProgramOutput;
use OpenAI\Responses\Responses\Output\OutputReasoningDeadline;
use OpenAI\Responses\Responses\Output\OutputShellCall;
use OpenAI\Responses\Responses\Output\OutputShellCallOutput;
use OpenAI\Responses\Responses\Output\OutputVideoMetadataCall;
use OpenAI\Responses\Responses\Output\OutputVideoMetadataCallOutput;
use OpenAI\Responses\Responses\Output\OutputVideoReadCall;
use OpenAI\Responses\Responses\Output\OutputVideoReadCallOutput;
use OpenAI\Responses\Responses\RetrieveResponse;
use OpenAI\Responses\Responses\Tool\ClockTool;
use OpenAI\Responses\Responses\Tool\ComputerTool;
use OpenAI\Responses\Responses\Tool\LocalShellTool;
use OpenAI\Responses\Responses\Tool\ProgrammaticToolCallingTool;
use OpenAI\Responses\Responses\Tool\ShellTool;
use OpenAI\Responses\Responses\Tool\VideoReadTool;
use OpenAI\Responses\Responses\Tool\WebSearchTool;
use OpenAI\Responses\Responses\ToolChoice\AllowedToolsToolChoice;
use OpenAI\Responses\Responses\ToolChoice\CustomToolChoice;
use OpenAI\Responses\Responses\ToolChoice\HostedToolChoice;
use OpenAI\Responses\Responses\ToolChoice\McpToolChoice;
use OpenAI\Testing\Enums\OverrideStrategy;
use OpenAI\Testing\Responses\Fixtures\Responses\Output\OutputAdditionalToolsFixture;
use OpenAI\Testing\Responses\Fixtures\Responses\Output\OutputConfigurationUpdateFixture;
use OpenAI\Testing\Responses\Fixtures\Responses\Output\OutputShellCallFixture;
use OpenAI\Testing\Responses\Fixtures\Responses\Output\OutputShellCallOutputFixture;

test('from', function () {
    $response = CreateResponse::from(createResponseResource(), meta());

    expect($response)
        ->toBeInstanceOf(CreateResponse::class)
        ->id->toBe('resp_67ccf18ef5fc8190b16dbee19bc54e5f087bb177ab789d5c')
        ->object->toBe('response')
        ->createdAt->toBe(1741484430)
        ->completedAt->toBe(1741484431)
        ->status->toBe('completed')
        ->error->toBeNull()
        ->incompleteDetails->toBeNull()
        ->instructions->toBeNull()
        ->maxOutputTokens->toBeNull()
        ->model->toBe('gpt-4o-2024-08-06')
        ->output->toBeArray()
        ->parallelToolCalls->toBeTrue()
        ->previousResponseId->toBeNull()
        ->conversation->toBeNull()
        ->reasoning->toBeInstanceOf(CreateResponseReasoning::class)
        ->store->toBeTrue()
        ->temperature->toBe(1.0)
        ->text->toBeInstanceOf(CreateResponseFormat::class)
        ->toolChoice->toBe('auto')
        ->tools->toBeArray()
        ->topP->toBe(1.0)
        ->truncation->toBe('disabled')
        ->usage->toBeInstanceOf(CreateResponseUsage::class)
        ->user->toBeNull()
        ->metadata->toBe([]);

    expect($response->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('from with conversation', function () {
    $payload = createResponseResource();
    $payload['conversation'] = ['id' => 'conv_123'];

    foreach ([CreateResponse::class, RetrieveResponse::class] as $class) {
        $response = $class::from($payload, meta());

        expect($response->conversation?->id)->toBe('conv_123');
        expect($response->toArray()['conversation'])->toBe(['id' => 'conv_123']);
    }
});

test('as array accessible', function () {
    $response = CreateResponse::from(createResponseResource(), meta());

    expect($response['id'])->toBe('resp_67ccf18ef5fc8190b16dbee19bc54e5f087bb177ab789d5c');
});

test('to array', function () {
    $response = CreateResponse::from(createResponseResource(), meta());

    $expected = createResponseResource();
    $expected['output_text'] = 'As of today, March 9, 2025, one notable positive news story...';

    expect($response->toArray())
        ->toBeArray()
        ->toBe($expected);
});

test('to array with no messages', function () {
    $payload = createResponseResource();
    $payload['output'] = [
        outputMessageOnlyRefusal(),
    ];

    $response = CreateResponse::from($payload, meta());

    expect($response->toArray())
        ->toBeArray()
        ->outputText->toBeNull();
});

test('output text joins the text parts without adding characters', function () {
    $text = fn (string $text): array => ['type' => 'output_text', 'text' => $text, 'annotations' => []];

    $payload = createResponseResource();
    $payload['output'] = [
        [...outputBasicMessage(), 'content' => [$text('{"city":"Tam'), $text('pa"}')]],
        [...outputBasicMessage(), 'content' => [$text("\nDone.")]],
    ];

    $response = CreateResponse::from($payload, meta());

    expect($response->outputText)
        ->toBe("{\"city\":\"Tampa\"}\nDone.");
});

test('from with text verbosity', function () {
    $payload = createResponseResource();
    $payload['text']['verbosity'] = 'low';
    unset($payload['verbosity']);

    foreach ([CreateResponse::class, RetrieveResponse::class] as $class) {
        $response = $class::from($payload, meta());

        expect($response)
            ->verbosity->toBe('low')
            ->text->verbosity->toBe('low');

        expect($response->toArray())
            ->text->toBe($payload['text'])
            ->verbosity->toBe('low');
    }
});

test('from with top level verbosity', function () {
    foreach ([CreateResponse::class, RetrieveResponse::class] as $class) {
        $response = $class::fake(['verbosity' => 'high']);

        expect($response)
            ->verbosity->toBe('high')
            ->text->verbosity->toBeNull();

        expect($response->toArray()['text'])->toBe(['format' => ['type' => 'text']]);
    }
});

test('fake', function () {
    $response = CreateResponse::fake();

    expect($response)
        ->id->toBe('resp_67ccf18ef5fc8190b16dbee19bc54e5f087bb177ab789d5c');
});

test('fake with the "replace" and "merge" strategy override', function () {
    $attributes = [
        'output' => [
            [
                'id' => 'msg_67ccd2bf17f0819081ff3bb2cf6508e60bb6a6b452d3795b',
                'role' => 'assistant',
                'type' => 'message',
                'status' => 'completed',
                'content' => [
                    [
                        'type' => 'output_text',
                        'text' => 'This is the fake test output',
                        'annotations' => [],
                    ],
                ],
            ],
        ],
    ];
    $response = CreateResponse::fake(
        $attributes,
        strategy: OverrideStrategy::Replace
    );

    expect($response)
        ->output->toBeArray()->toHaveCount(1)
        ->outputText->toBe('This is the fake test output');

    $response = CreateResponse::fake(
        $attributes,
    );

    expect($response)
        ->output->toBeArray()->toHaveCount(2)
        ->outputText->toBe('This is the fake test outputAs of today, March 9, 2025, one notable positive news story...');
});

test('fake with override', function () {
    $response = CreateResponse::fake([
        'id' => 'resp_1234',
        'object' => 'custom_response',
        'status' => 'failed',
        'output' => [
            outputBasicMessage(),
        ],
    ]);

    expect($response)
        ->id->toBe('resp_1234')
        ->object->toBe('custom_response')
        ->status->toBe('failed')
        ->output->toBeArray();

    expect($response->output[0]['content'][0])
        ->type->toBe('output_text')
        ->text->toBe('This is a basic message.');
});

test('from with missing store field defaults to true', function () {
    $response = CreateResponse::fake();

    expect($response)
        ->toBeInstanceOf(CreateResponse::class)
        ->store->toBeTrue();
});

test('from with null store field defaults to true', function () {
    $response = CreateResponse::fake(['store' => null]);

    expect($response)
        ->toBeInstanceOf(CreateResponse::class)
        ->store->toBeTrue();
});

test('from with false store field', function () {
    $response = CreateResponse::fake(['store' => false]);

    expect($response)
        ->toBeInstanceOf(CreateResponse::class)
        ->store->toBeFalse();
});

test('from with missing text field', function () {
    $response = CreateResponse::fake(['text' => null]);

    expect($response)
        ->toBeInstanceOf(CreateResponse::class)
        ->text->toBeNull();
});

test('from with null text field', function () {
    $response = CreateResponse::fake(['text' => null]);

    expect($response)
        ->toBeInstanceOf(CreateResponse::class)
        ->text->toBeNull();
});

test('to array with null text field', function () {
    $response = CreateResponse::fake(['text' => null]);

    $array = $response->toArray();

    expect($array)
        ->toBeArray()
        ->text->toBeNull();
});

test('programmatic tool calling output', function () {
    $payload = createResponseResource();
    $payload['output'] = [
        outputProgram(),
        outputFunctionToolCallFromProgram(),
        outputProgramOutput(),
    ];
    $payload['tools'] = [
        toolFunctionProgrammatic(),
        toolProgrammaticToolCalling(),
    ];
    $payload['tool_choice'] = toolProgrammaticToolCalling();

    $response = CreateResponse::from($payload, meta());

    expect($response)
        ->output->{0}->toBeInstanceOf(OutputProgram::class)
        ->output->{1}->toBeInstanceOf(OutputFunctionToolCall::class)
        ->output->{1}->caller->callerId->toBe('call_prog_123')
        ->output->{2}->toBeInstanceOf(OutputProgramOutput::class)
        ->tools->{1}->toBeInstanceOf(ProgrammaticToolCallingTool::class)
        ->toolChoice->toBeInstanceOf(HostedToolChoice::class)
        ->toolChoice->type->toBe('programmatic_tool_calling');

    expect($response->toArray()['output'])
        ->toBe($payload['output']);

    expect($response->toArray()['tools'])
        ->toBe($payload['tools']);

    expect($response->toArray()['tool_choice'])
        ->toBe($payload['tool_choice']);
});

test('clock tool output', function () {
    $payload = createResponseResource();
    $payload['output'] = [outputClockCall(), outputClockCallOutput(), outputReasoningDeadline(), outputCurrentTimeReminder()];
    $payload['tools'] = [toolClock()];

    foreach ([CreateResponse::class, RetrieveResponse::class] as $class) {
        $response = $class::from($payload, meta());

        expect($response->output[0])->toBeInstanceOf(OutputClockCall::class)
            ->and($response->output[1])->toBeInstanceOf(OutputClockCallOutput::class)
            ->and($response->output[2])->toBeInstanceOf(OutputReasoningDeadline::class)
            ->and($response->output[3])->toBeInstanceOf(OutputCurrentTimeReminder::class)
            ->and($response->tools[0])->toBeInstanceOf(ClockTool::class)
            ->and($response->toArray()['output'])->toBe($payload['output'])
            ->and($response->toArray()['tools'])->toBe($payload['tools']);
    }
});

test('video read tool output', function () {
    $payload = createResponseResource();
    $payload['output'] = [outputVideoMetadataCall(), outputVideoMetadataCallOutput(), outputVideoReadCall(), outputVideoReadCallOutput()];
    $payload['tools'] = [toolVideoRead()];

    foreach ([CreateResponse::class, RetrieveResponse::class] as $class) {
        $response = $class::from($payload, meta());

        expect($response->output[0])->toBeInstanceOf(OutputVideoMetadataCall::class)
            ->and($response->output[1])->toBeInstanceOf(OutputVideoMetadataCallOutput::class)
            ->and($response->output[2])->toBeInstanceOf(OutputVideoReadCall::class)
            ->and($response->output[3])->toBeInstanceOf(OutputVideoReadCallOutput::class)
            ->and($response->tools[0])->toBeInstanceOf(VideoReadTool::class)
            ->and($response->toArray()['output'])->toBe($payload['output'])
            ->and($response->toArray()['tools'])->toBe($payload['tools']);
    }
});

test('from with apply patch tool choice', function () {
    $payload = createResponseResource();
    $payload['tool_choice'] = ['type' => 'apply_patch'];

    $response = CreateResponse::from($payload, meta());

    expect($response->toolChoice)
        ->toBeInstanceOf(HostedToolChoice::class)
        ->type->toBe('apply_patch');
});

test('from with hosted tool choice', function (string $type) {
    $payload = createResponseResource();
    $payload['tool_choice'] = ['type' => $type];

    foreach ([CreateResponse::class, RetrieveResponse::class] as $class) {
        $response = $class::from($payload, meta());

        expect($response->toolChoice)
            ->toBeInstanceOf(HostedToolChoice::class)
            ->type->toBe($type);

        expect($response->toArray()['tool_choice'])
            ->toBe($payload['tool_choice']);
    }
})->with(['code_interpreter', 'computer', 'computer_use', 'image_generation', 'web_search_preview_2025_03_11']);

test('from with custom tool choice', function () {
    $payload = createResponseResource();
    $payload['tool_choice'] = ['name' => 'code_exec', 'type' => 'custom'];

    $response = CreateResponse::from($payload, meta());

    expect($response->toolChoice)
        ->toBeInstanceOf(CustomToolChoice::class)
        ->name->toBe('code_exec')
        ->type->toBe('custom');

    expect($response->toArray()['tool_choice'])
        ->toBe($payload['tool_choice']);
});

test('from with mcp tool choice', function () {
    $payload = createResponseResource();
    $payload['tool_choice'] = ['server_label' => 'deepwiki', 'type' => 'mcp', 'name' => 'ask_question'];

    $response = CreateResponse::from($payload, meta());

    expect($response->toolChoice)
        ->toBeInstanceOf(McpToolChoice::class)
        ->serverLabel->toBe('deepwiki')
        ->type->toBe('mcp')
        ->name->toBe('ask_question');

    expect($response->toArray()['tool_choice'])
        ->toBe($payload['tool_choice']);
});

test('from with allowed tools tool choice', function () {
    $payload = createResponseResource();
    $payload['tool_choice'] = [
        'mode' => 'required',
        'tools' => [
            ['type' => 'function', 'name' => 'get_weather'],
            ['type' => 'mcp', 'server_label' => 'deepwiki'],
            ['type' => 'image_generation'],
        ],
        'type' => 'allowed_tools',
    ];

    $response = CreateResponse::from($payload, meta());

    expect($response->toolChoice)
        ->toBeInstanceOf(AllowedToolsToolChoice::class)
        ->mode->toBe('required')
        ->tools->toBe($payload['tool_choice']['tools'])
        ->type->toBe('allowed_tools');

    expect($response->toArray()['tool_choice'])
        ->toBe($payload['tool_choice']);
});

test('parses the local shell tool and the dated web search tool', function () {
    $attributes = createResponseResource();
    $attributes['tools'] = [
        ['type' => 'local_shell'],
        ['type' => 'web_search_2025_08_26', 'search_context_size' => 'medium', 'user_location' => null],
    ];

    foreach ([CreateResponse::class, RetrieveResponse::class] as $class) {
        $response = $class::from($attributes, meta());

        expect($response->tools[0])->toBeInstanceOf(LocalShellTool::class)
            ->and($response->tools[1])->toBeInstanceOf(WebSearchTool::class)
            ->and($response->tools[1]->type)->toBe('web_search_2025_08_26')
            ->and($response->toArray()['tools'][0])->toBe(['type' => 'local_shell']);
    }
});

test('parses shell tools independently of shell output', function () {
    $attributes = createResponseResource();
    $attributes['tools'] = [['type' => 'shell', 'environment' => ['type' => 'container_reference', 'container_id' => 'cntr_123']]];
    $attributes['output'] = [];
    $attributes['tool_choice'] = ['type' => 'shell'];

    foreach ([CreateResponse::class, RetrieveResponse::class] as $class) {
        $response = $class::from($attributes, meta());

        expect($response->tools[0])->toBeInstanceOf(ShellTool::class);
        expect($response->toArray()['tools'])->toEqual($attributes['tools']);
        expect($response->toArray()['tool_choice'])->toBe(['type' => 'shell']);
    }
});

test('parses shell output independently of shell tools', function () {
    $attributes = createResponseResource();
    $attributes['tools'] = [];
    $attributes['output'] = [
        OutputShellCallFixture::ATTRIBUTES,
        OutputShellCallOutputFixture::ATTRIBUTES,
    ];

    foreach ([CreateResponse::class, RetrieveResponse::class] as $class) {
        $response = $class::from($attributes, meta());

        expect($response->output[0])->toBeInstanceOf(OutputShellCall::class);
        expect($response->output[1])->toBeInstanceOf(OutputShellCallOutput::class);
        expect($response->output[1]->output[0]->outcome->exitCode)->toBe(0);
        expect($response->toArray()['output'])->toEqual($attributes['output']);
    }
});

test('parses the computer tool and its batched actions', function () {
    $attributes = createResponseResource();
    $attributes['tools'] = [['type' => 'computer']];
    $attributes['output'] = [[
        'id' => 'cu_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'type' => 'computer_call',
        'status' => 'completed',
        'actions' => [['type' => 'screenshot']],
        'call_id' => 'call_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
    ]];

    foreach ([CreateResponse::class, RetrieveResponse::class] as $class) {
        $response = $class::from($attributes, meta());

        expect($response->tools[0])->toBeInstanceOf(ComputerTool::class);
        expect($response->output[0])->toBeInstanceOf(OutputComputerToolCall::class);
        expect($response->output[0]->actions[0])->toBeInstanceOf(OutputComputerActionScreenshot::class);
        expect($response->toArray()['tools'])->toBe($attributes['tools']);
    }
});

test('from and to array with tool usage and prompt cache fields', function () {
    $fields = [
        'tool_usage' => [
            'image_gen' => [
                'input_tokens' => 120,
                'input_tokens_details' => ['image_tokens' => 80, 'text_tokens' => 40],
                'output_tokens' => 256,
                'total_tokens' => 376,
                'output_tokens_details' => ['image_tokens' => 256, 'text_tokens' => 0],
            ],
            'web_search' => ['num_requests' => 2],
        ],
        'prompt_cache_options' => ['mode' => 'implicit', 'ttl' => '12h', 'comparison_response_id' => 'resp_123'],
        'prompt_cache_retention' => '24h',
        'prompt_cache_diagnostics' => [
            'type' => 'cache_miss',
            'reason' => 'tools_changed',
            'cache_missed_tokens' => 128,
        ],
    ];

    $response = CreateResponse::from([...createResponseResource(), ...$fields], meta());

    expect($response)
        ->toolUsage->toBeInstanceOf(CreateResponseToolUsage::class)
        ->promptCacheOptions->toBeInstanceOf(CreateResponsePromptCacheOptions::class)
        ->promptCacheRetention->toBe('24h')
        ->promptCacheDiagnostics->toBeInstanceOf(CreateResponsePromptCacheDiagnostics::class);

    expect($response->toolUsage)
        ->imageGen->totalTokens->toBe(376)
        ->webSearch->numRequests->toBe(2);

    expect($response->promptCacheOptions)
        ->mode->toBe('implicit')
        ->ttl->toBe('12h')
        ->comparisonResponseId->toBe('resp_123');

    expect($response->promptCacheDiagnostics)
        ->type->toBe('cache_miss')
        ->reason->toBe('tools_changed')
        ->cacheMissedTokens->toBe(128);

    expect(array_intersect_key($response->toArray(), $fields))->toBe($fields);
});

test('to array leaves out missing tool usage and prompt cache fields', function () {
    $fields = [
        'tool_usage' => null,
        'prompt_cache_options' => null,
        'prompt_cache_retention' => null,
        'prompt_cache_diagnostics' => null,
    ];

    expect(CreateResponse::from(createResponseResource(), meta())->toArray())->not->toHaveKeys(array_keys($fields))
        ->and(CreateResponse::from([...createResponseResource(), ...$fields], meta())->toArray())->not->toHaveKeys(array_keys($fields));
});

test('additional tools output', function () {
    $payload = createResponseResource();
    $payload['output'] = [OutputAdditionalToolsFixture::ATTRIBUTES];

    foreach ([CreateResponse::class, RetrieveResponse::class] as $class) {
        $response = $class::from($payload, meta());

        expect($response->output[0])->toBeInstanceOf(OutputAdditionalTools::class)
            ->and($response->toArray()['output'])->toBe($payload['output']);
    }
});

test('configuration update output', function () {
    $payload = createResponseResource();
    $payload['output'] = [OutputConfigurationUpdateFixture::ATTRIBUTES];

    foreach ([CreateResponse::class, RetrieveResponse::class] as $class) {
        $response = $class::from($payload, meta());

        expect($response->output[0])->toBeInstanceOf(OutputConfigurationUpdate::class)
            ->and($response->toArray()['output'])->toBe($payload['output']);
    }
});

test('from and to array with moderation', function () {
    $attributes = [...createResponseResource(), 'moderation' => responseModeration()];

    $response = CreateResponse::from($attributes, meta());

    expect($response->moderation->input->flagged)->toBeTrue();
    expect($response->toArray()['moderation'])->toEqual(responseModeration());
    expect(CreateResponse::from(createResponseResource(), meta()))
        ->moderation->toBeNull()
        ->toArray()->not->toHaveKey('moderation');
});
