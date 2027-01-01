<?php

use OpenAI\Exceptions\UnknownEventException;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\Responses\CreateResponse;
use OpenAI\Responses\Responses\CreateStreamedResponse;
use OpenAI\Responses\Responses\Output\ApplyPatchOperation\OutputApplyPatchOperationCreateFile;
use OpenAI\Responses\Responses\Output\OutputAdditionalTools;
use OpenAI\Responses\Responses\Output\OutputApplyPatchToolCall;
use OpenAI\Responses\Responses\Output\OutputClockCallOutput;
use OpenAI\Responses\Responses\Output\OutputCompaction;
use OpenAI\Responses\Responses\Output\OutputConfigurationUpdate;
use OpenAI\Responses\Responses\Output\OutputCurrentTimeReminder;
use OpenAI\Responses\Responses\Output\OutputCustomToolCall;
use OpenAI\Responses\Responses\Output\OutputFunctionToolCall;
use OpenAI\Responses\Responses\Output\OutputImageGenerationToolCall;
use OpenAI\Responses\Responses\Output\OutputLocalShellCall;
use OpenAI\Responses\Responses\Output\OutputProgram;
use OpenAI\Responses\Responses\Output\OutputProgramOutput;
use OpenAI\Responses\Responses\Output\OutputReasoning;
use OpenAI\Responses\Responses\Output\OutputReasoningDeadline;
use OpenAI\Responses\Responses\Output\OutputReasoningText;
use OpenAI\Responses\Responses\Output\OutputShellCall;
use OpenAI\Responses\Responses\Output\OutputShellCallOutput;
use OpenAI\Responses\Responses\Output\OutputToolSearchCall;
use OpenAI\Responses\Responses\Output\OutputToolSearchOutput;
use OpenAI\Responses\Responses\Output\OutputVideoMetadataCall;
use OpenAI\Responses\Responses\Output\OutputVideoMetadataCallOutput;
use OpenAI\Responses\Responses\Output\OutputVideoReadCall;
use OpenAI\Responses\Responses\Output\OutputVideoReadCallOutput;
use OpenAI\Responses\Responses\Streaming\ApplyPatchCallOperationDiffDelta;
use OpenAI\Responses\Responses\Streaming\ApplyPatchCallOperationDiffDone;
use OpenAI\Responses\Responses\Streaming\CompactionCompacting;
use OpenAI\Responses\Responses\Streaming\ContentPart;
use OpenAI\Responses\Responses\Streaming\CustomToolCallInputDelta;
use OpenAI\Responses\Responses\Streaming\CustomToolCallInputDone;
use OpenAI\Responses\Responses\Streaming\ImageGenerationPartialImage;
use OpenAI\Responses\Responses\Streaming\OutputItem;
use OpenAI\Responses\Responses\Streaming\OutputTextDelta;
use OpenAI\Responses\Responses\Streaming\OutputTextDone;
use OpenAI\Responses\Responses\Streaming\RateLimits;
use OpenAI\Responses\Responses\Streaming\ReasoningTextDelta;
use OpenAI\Responses\Responses\Streaming\ReasoningTextDone;
use OpenAI\Responses\Responses\Streaming\RefusalDelta;
use OpenAI\Responses\Responses\Streaming\RefusalDone;
use OpenAI\Responses\Responses\Streaming\Response;
use OpenAI\Responses\Responses\Tool\WebSearchTool;
use OpenAI\Testing\Responses\Fixtures\Responses\Output\OutputAdditionalToolsFixture;
use OpenAI\Testing\Responses\Fixtures\Responses\Output\OutputConfigurationUpdateFixture;
use OpenAI\Testing\Responses\Fixtures\Responses\Output\OutputShellCallFixture;
use OpenAI\Testing\Responses\Fixtures\Responses\Output\OutputShellCallOutputFixture;

test('fake', function () {
    $response = CreateStreamedResponse::fake();

    expect($response->getIterator()->current()->response)
        ->toBeInstanceOf(Response::class)
        ->type->toBe('response.created')
        ->response->toBeInstanceOf(CreateResponse::class)
        ->response->id->toBe('resp_67c9fdcecf488190bdd9a0409de3a1ec07b8b0ad4e5eb654');
});

test('from', function () {
    $response = CreateStreamedResponse::fake(responseCompletionSteamCreatedEvent());

    expect($response->getIterator()->current())
        ->toBeInstanceOf(CreateStreamedResponse::class)
        ->event->toBe('response.created')
        ->response->toBeInstanceOf(Response::class)
        ->response->type->toBe('response.created')
        ->response->response->toBeInstanceOf(CreateResponse::class)
        ->response->response->id->toBe('resp_67ccf18ef5fc8190b16dbee19bc54e5f087bb177ab789d5c');
});

test('response events keep the text verbosity', function () {
    $response = CreateStreamedResponse::fake(responseImageGenerationStream());

    $event = $response->getIterator()->current();

    expect($event)
        ->event->toBe('response.created')
        ->response->response->verbosity->toBe('medium')
        ->and($event->response->response->toArray()['text'])->toBe(['format' => ['type' => 'text'], 'verbosity' => 'medium']);
});

test('partial image event keeps image metadata', function () {
    $response = CreateStreamedResponse::fake(responseImageGenerationStream());

    $events = array_column(iterator_to_array($response->getIterator()), column_key: null, index_key: 'event');
    $event = $events['response.image_generation_call.partial_image'];

    expect($event)
        ->event->toBe('response.image_generation_call.partial_image')
        ->response->toBeInstanceOf(ImageGenerationPartialImage::class);

    $metadata = [
        'background' => 'opaque',
        'output_format' => 'png',
        'quality' => 'high',
        'size' => '1536x1024',
    ];

    expect(array_intersect_key($event->toArray()['data'], $metadata))->toBe($metadata);

    expect($event->response)
        ->background->toBe('opaque')
        ->outputFormat->toBe('png')
        ->quality->toBe('high')
        ->size->toBe('1536x1024');
});

test('partial image event without image metadata', function (array $metadata) {
    $attributes = [
        'type' => 'response.image_generation_call.partial_image',
        'output_index' => 1,
        'item_id' => 'ig_123',
        'sequence_number' => 7,
        'partial_image_index' => 0,
        'partial_image_b64' => 'aW1hZ2U=',
    ];

    $response = ImageGenerationPartialImage::from([...$attributes, ...$metadata], meta());

    expect($response->toArray())->toBe($attributes);

    expect($response)
        ->background->toBeNull()
        ->outputFormat->toBeNull()
        ->quality->toBeNull()
        ->size->toBeNull();
})->with([
    'omitted fields' => [[]],
    'null fields' => [['background' => null, 'output_format' => null, 'quality' => null, 'size' => null]],
]);

test('output text delta event keeps logprobs', function () {
    $response = CreateStreamedResponse::fake(responseOutputTextDeltaLogprobsEvent());

    $event = $response->getIterator()->current();

    expect($event)
        ->event->toBe('response.output_text.delta')
        ->response->toBeInstanceOf(OutputTextDelta::class)
        ->response->delta->toBe('Hi')
        ->response->logprobs->toBe([
            ['token' => 'Hi', 'logprob' => -0.1, 'top_logprobs' => [
                ['token' => 'Hi', 'logprob' => -0.1],
                ['token' => 'Hello', 'logprob' => -2.5],
            ]],
        ])
        ->and($event->response->toArray())->toHaveKey('logprobs');
});

test('output text done event keeps logprobs', function () {
    $response = CreateStreamedResponse::fake(responseOutputTextDoneLogprobsEvent());

    $event = $response->getIterator()->current();

    expect($event)
        ->event->toBe('response.output_text.done')
        ->response->toBeInstanceOf(OutputTextDone::class)
        ->response->text->toBe('Hi')
        ->response->logprobs->toHaveCount(1)
        ->and($event->response->toArray())->toHaveKey('logprobs');
});

test('output text events without logprobs', function () {
    $response = CreateStreamedResponse::fake(responseCompletionSteamCreatedEvent());

    expect(OutputTextDelta::from(['type' => 'x', 'content_index' => 0, 'delta' => 'a', 'item_id' => 'i', 'output_index' => 0, 'sequence_number' => 1], $response->meta()))
        ->logprobs->toBeNull()
        ->and(OutputTextDelta::from(['type' => 'x', 'content_index' => 0, 'delta' => 'a', 'item_id' => 'i', 'output_index' => 0, 'sequence_number' => 1], $response->meta())->toArray())->not->toHaveKey('logprobs');
});

test('response events keep the completion time', function () {
    $response = CreateStreamedResponse::fake(responseImageGenerationStream());

    $events = iterator_to_array($response->getIterator());

    expect($events[0])
        ->event->toBe('response.created')
        ->response->response->completedAt->toBeNull()
        ->and(end($events))
        ->event->toBe('response.completed')
        ->response->response->completedAt->toBe(1741484430);
});

test('refusal delta event keeps the sequence number', function () {
    $response = CreateStreamedResponse::fake(responseRefusalDeltaEvent());
    $event = $response->getIterator()->current();

    expect($event)
        ->event->toBe('response.refusal.delta')
        ->response->toBeInstanceOf(RefusalDelta::class)
        ->response->sequenceNumber->toBe(4)
        ->and($event->response->toArray())->toHaveKey('sequence_number', 4);
});

test('refusal done event keeps the sequence number', function () {
    $response = CreateStreamedResponse::fake(responseRefusalDoneEvent());
    $event = $response->getIterator()->current();

    expect($event)
        ->event->toBe('response.refusal.done')
        ->response->toBeInstanceOf(RefusalDone::class)
        ->response->sequenceNumber->toBe(5)
        ->and($event->response->toArray())->toHaveKey('sequence_number', 5);
});

test('reasoning text delta event', function () {
    $response = CreateStreamedResponse::fake(responseReasoningTextDeltaEvent());

    expect($response->getIterator()->current())
        ->toBeInstanceOf(CreateStreamedResponse::class)
        ->event->toBe('response.reasoning_text.delta')
        ->response->toBeInstanceOf(ReasoningTextDelta::class)
        ->response->delta->toBe('Let me analyze')
        ->response->itemId->toBe('item_123')
        ->response->outputIndex->toBe(0)
        ->response->contentIndex->toBe(0)
        ->response->sequenceNumber->toBe(5);
});

test('reasoning text done event', function () {
    $response = CreateStreamedResponse::fake(responseReasoningTextDoneEvent());

    expect($response->getIterator()->current())
        ->toBeInstanceOf(CreateStreamedResponse::class)
        ->event->toBe('response.reasoning_text.done')
        ->response->toBeInstanceOf(ReasoningTextDone::class)
        ->response->text->toBe('Let me analyze this problem step by step to provide the best solution.')
        ->response->itemId->toBe('item_123')
        ->response->outputIndex->toBe(0)
        ->response->contentIndex->toBe(0)
        ->response->sequenceNumber->toBe(10);
});

test('apply patch call operation diff delta event', function () {
    $response = CreateStreamedResponse::fake(responseApplyPatchCallOperationDiffDeltaEvent());

    expect($response->getIterator()->current())
        ->toBeInstanceOf(CreateStreamedResponse::class)
        ->event->toBe('response.apply_patch_call_operation_diff.delta')
        ->response->toBeInstanceOf(ApplyPatchCallOperationDiffDelta::class)
        ->response->delta->toBe("@@\n-old line\n+new line")
        ->response->itemId->toBe('apc_123')
        ->response->outputIndex->toBe(0)
        ->response->sequenceNumber->toBe(2)
        ->response->obfuscation->toBe('obfuscated_123');
});

test('apply patch call operation diff done event', function () {
    $response = CreateStreamedResponse::fake(responseApplyPatchCallOperationDiffDoneEvent());

    expect($response->getIterator()->current())
        ->toBeInstanceOf(CreateStreamedResponse::class)
        ->event->toBe('response.apply_patch_call_operation_diff.done')
        ->response->toBeInstanceOf(ApplyPatchCallOperationDiffDone::class)
        ->response->diff->toBe("@@\n-old line\n+new line")
        ->response->itemId->toBe('apc_123')
        ->response->outputIndex->toBe(0)
        ->response->sequenceNumber->toBe(3);
});

test('rate limits updated event', function () {
    $response = CreateStreamedResponse::fake(responseRateLimitsUpdatedEvent());

    expect($response->getIterator()->current())
        ->toBeInstanceOf(CreateStreamedResponse::class)
        ->event->toBe('response.rate_limits.updated')
        ->response->toBeInstanceOf(RateLimits::class)
        ->response->toArray()->toBe([
            'type' => 'response.rate_limits.updated',
        ]);
});

test('output item done event with compaction item', function () {
    $response = CreateStreamedResponse::fake(responseOutputItemCompactionDoneEvent());

    expect($response->getIterator()->current())
        ->toBeInstanceOf(CreateStreamedResponse::class)
        ->event->toBe('response.output_item.done')
        ->response->toBeInstanceOf(OutputItem::class)
        ->response->outputIndex->toBe(0)
        ->response->sequenceNumber->toBe(11)
        ->response->item->toBeInstanceOf(OutputCompaction::class)
        ->response->item->id->toBe('cmp_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->response->item->encryptedContent->toBe('encrypted_string_value')
        ->response->item->createdBy->toBe('user_123');
});

test('output item done event keeps reasoning item content', function () {
    $item = outputReasoning();
    $item = [
        'id' => $item['id'],
        'summary' => $item['summary'],
        'type' => $item['type'],
        'content' => [
            [
                'text' => 'The user asks for the capital of France.',
                'type' => 'reasoning_text',
            ],
        ],
        'encrypted_content' => $item['encrypted_content'],
        'status' => $item['status'],
    ];

    $response = CreateStreamedResponse::from([
        'type' => 'response.output_item.done',
        'output_index' => 0,
        'sequence_number' => 4,
        'item' => $item,
        '__meta' => meta(),
    ]);

    expect($response->response->item)
        ->toBeInstanceOf(OutputReasoning::class)
        ->content->{0}->text->toBe('The user asks for the capital of France.')
        ->and($response->response->item->toArray())->toBe($item);
});

test('output item added event with program item', function () {
    $response = CreateStreamedResponse::from([
        'type' => 'response.output_item.added',
        'output_index' => 0,
        'sequence_number' => 1,
        'item' => outputProgram(),
        '__meta' => meta(),
    ]);

    expect($response)
        ->event->toBe('response.output_item.added')
        ->response->toBeInstanceOf(OutputItem::class)
        ->response->item->toBeInstanceOf(OutputProgram::class);
});

test('output item done event with program function call', function () {
    $response = CreateStreamedResponse::from([
        'type' => 'response.output_item.done',
        'output_index' => 1,
        'sequence_number' => 2,
        'item' => outputFunctionToolCallFromProgram(),
        '__meta' => meta(),
    ]);

    expect($response)
        ->event->toBe('response.output_item.done')
        ->response->toBeInstanceOf(OutputItem::class)
        ->response->item->toBeInstanceOf(OutputFunctionToolCall::class)
        ->response->item->caller->callerId->toBe('call_prog_123');
});

test('output item done event with program output item', function () {
    $response = CreateStreamedResponse::from([
        'type' => 'response.output_item.done',
        'output_index' => 2,
        'sequence_number' => 3,
        'item' => outputProgramOutput(),
        '__meta' => meta(),
    ]);

    expect($response)
        ->event->toBe('response.output_item.done')
        ->response->toBeInstanceOf(OutputItem::class)
        ->response->item->toBeInstanceOf(OutputProgramOutput::class);
});

test('output item done event with clock item', function (array $item, string $class) {
    $response = CreateStreamedResponse::from([
        'type' => 'response.output_item.done',
        'output_index' => 2,
        'sequence_number' => 3,
        'item' => $item,
        '__meta' => meta(),
    ]);

    expect($response)
        ->event->toBe('response.output_item.done')
        ->response->toBeInstanceOf(OutputItem::class)
        ->response->item->toBeInstanceOf($class);
})->with([
    'clock call output' => [fn (): array => outputClockCallOutput(), OutputClockCallOutput::class],
    'reasoning deadline' => [fn (): array => outputReasoningDeadline(), OutputReasoningDeadline::class],
    'current time reminder' => [fn (): array => outputCurrentTimeReminder(), OutputCurrentTimeReminder::class],
]);

test('output item done event with video item', function (array $item, string $class) {
    $response = CreateStreamedResponse::from([
        'type' => 'response.output_item.done',
        'output_index' => 0,
        'sequence_number' => 3,
        'item' => $item,
        '__meta' => meta(),
    ]);

    expect($response)
        ->event->toBe('response.output_item.done')
        ->response->toBeInstanceOf(OutputItem::class)
        ->response->item->toBeInstanceOf($class);
})->with([
    'video metadata call' => [fn (): array => outputVideoMetadataCall(), OutputVideoMetadataCall::class],
    'video metadata call output' => [fn (): array => outputVideoMetadataCallOutput(), OutputVideoMetadataCallOutput::class],
    'video read call' => [fn (): array => outputVideoReadCall(), OutputVideoReadCall::class],
    'video read call output' => [fn (): array => outputVideoReadCallOutput(), OutputVideoReadCallOutput::class],
]);

test('output item done event with local shell call item', function () {
    $response = CreateStreamedResponse::from([
        'type' => 'response.output_item.done',
        'output_index' => 0,
        'sequence_number' => 1,
        'item' => outputLocalShellCall(),
        '__meta' => meta(),
    ]);

    expect($response)
        ->event->toBe('response.output_item.done')
        ->response->toBeInstanceOf(OutputItem::class)
        ->response->item->toBeInstanceOf(OutputLocalShellCall::class)
        ->response->item->callId->toBe('call_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c');
});

test('output item done event with failed image generation call', function () {
    $response = CreateStreamedResponse::from([
        'type' => 'response.output_item.done',
        'output_index' => 0,
        'sequence_number' => 1,
        'item' => [
            ...outputImageGenerationToolCall(),
            'result' => null,
            'status' => 'failed',
            'error' => ['code' => 'moderation_blocked', 'message' => 'Your request was rejected.', 'param' => null, 'type' => 'image_generation_user_error'],
        ],
        '__meta' => meta(),
    ]);

    expect($response->response->item)
        ->toBeInstanceOf(OutputImageGenerationToolCall::class)
        ->error->code->toBe('moderation_blocked');
});

test('output item added event with tool search call item', function () {
    $response = CreateStreamedResponse::fake(responseOutputItemToolSearchCallAddedEvent());

    expect($response->getIterator()->current())
        ->toBeInstanceOf(CreateStreamedResponse::class)
        ->event->toBe('response.output_item.added')
        ->response->toBeInstanceOf(OutputItem::class)
        ->response->outputIndex->toBe(0)
        ->response->sequenceNumber->toBe(12)
        ->response->item->toBeInstanceOf(OutputToolSearchCall::class)
        ->response->item->id->toBe('tsc_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->response->item->callId->toBe('call_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->response->item->type->toBe('tool_search_call');
});

test('output item done event with tool search output item', function () {
    $response = CreateStreamedResponse::fake(responseOutputItemToolSearchOutputDoneEvent());

    expect($response->getIterator()->current())
        ->toBeInstanceOf(CreateStreamedResponse::class)
        ->event->toBe('response.output_item.done')
        ->response->toBeInstanceOf(OutputItem::class)
        ->response->outputIndex->toBe(1)
        ->response->sequenceNumber->toBe(13)
        ->response->item->toBeInstanceOf(OutputToolSearchOutput::class)
        ->response->item->id->toBe('tso_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->response->item->tools->toHaveCount(1)
        ->response->item->tools->{0}->toBeInstanceOf(WebSearchTool::class)
        ->response->item->type->toBe('tool_search_output');
});

test('output item done event with apply patch call item', function () {
    $response = CreateStreamedResponse::fake(responseOutputItemApplyPatchCallDoneEvent());

    expect($response->getIterator()->current())
        ->toBeInstanceOf(CreateStreamedResponse::class)
        ->event->toBe('response.output_item.done')
        ->response->toBeInstanceOf(OutputItem::class)
        ->response->outputIndex->toBe(2)
        ->response->sequenceNumber->toBe(14)
        ->response->item->toBeInstanceOf(OutputApplyPatchToolCall::class)
        ->response->item->operation->toBeInstanceOf(OutputApplyPatchOperationCreateFile::class)
        ->response->item->operation->path->toBe('tasks.md')
        ->response->item->type->toBe('apply_patch_call');
});

test('streams shell commands and output through the completed response', function () {
    $stream = CreateStreamedResponse::fake(responseShellEvents());
    $events = iterator_to_array($stream->getIterator());

    expect(array_column($events, 'event'))->toBe([
        'response.output_item.added',
        'response.shell_call_command.added',
        'response.shell_call_command.delta',
        'response.shell_call_command.done',
        'response.output_item.done',
        'response.output_item.added',
        'response.shell_call_output_content.delta',
        'response.shell_call_output_content.done',
        'response.output_item.done',
        'response.completed',
    ]);
    expect($events[0]->response->item)->toBeInstanceOf(OutputShellCall::class);
    expect($events[2]->response->delta)->toBe('python ');
    expect($events[6]->response->delta)->toBe(['stdout' => '{"skill":"sandbox-word-count","word_count":7}']);
    expect($events[7]->response->output[0]->outcome->exitCode)->toBe(0);
    expect($events[8]->response->item)->toBeInstanceOf(OutputShellCallOutput::class);
    expect($events[9]->response->response->toArray()['output'])->toEqual([
        OutputShellCallFixture::ATTRIBUTES,
        OutputShellCallOutputFixture::ATTRIBUTES,
    ]);

    foreach ($events as $sequence => $event) {
        expect($event->toArray()['data']['sequence_number'])->toBe($sequence);
    }
});

test('streams a custom tool call and its input', function () {
    $stream = CreateStreamedResponse::fake(responseCustomToolCallEvents());
    $events = iterator_to_array($stream->getIterator());

    expect(array_column($events, 'event'))->toBe([
        'response.output_item.added',
        'response.custom_tool_call_input.delta',
        'response.custom_tool_call_input.delta',
        'response.custom_tool_call_input.done',
        'response.output_item.done',
    ]);

    expect($events[0]->response->item)
        ->toBeInstanceOf(OutputCustomToolCall::class)
        ->input->toBe('');

    expect($events[1]->response)
        ->toBeInstanceOf(CustomToolCallInputDelta::class)
        ->delta->toBe('print("hello')
        ->itemId->toBe('ctc_6890e975e86c819c9338825b3e1994810694874912ae0ea6')
        ->outputIndex->toBe(1)
        ->sequenceNumber->toBe(5);

    expect($events[3]->response)
        ->toBeInstanceOf(CustomToolCallInputDone::class)
        ->input->toBe('print("hello world")')
        ->sequenceNumber->toBe(7);

    expect($events[4]->response->item)
        ->toBeInstanceOf(OutputCustomToolCall::class)
        ->callId->toBe('call_aGiFQkRWSWAIsMQ19fKqxUgb')
        ->name->toBe('code_exec')
        ->input->toBe('print("hello world")');

    expect($events[3]->toArray()['data'])->toBe([
        'type' => 'response.custom_tool_call_input.done',
        'input' => 'print("hello world")',
        'item_id' => 'ctc_6890e975e86c819c9338825b3e1994810694874912ae0ea6',
        'output_index' => 1,
        'sequence_number' => 7,
    ]);

    expect($events[1]->toArray())->toBe([
        'event' => 'response.custom_tool_call_input.delta',
        'data' => [
            'type' => 'response.custom_tool_call_input.delta',
            'delta' => 'print("hello',
            'item_id' => 'ctc_6890e975e86c819c9338825b3e1994810694874912ae0ea6',
            'output_index' => 1,
            'sequence_number' => 5,
        ],
    ]);
});

test('fake custom tool call input events', function () {
    expect(CustomToolCallInputDelta::fake())
        ->delta->toBe('print("hello')
        ->itemId->toBe('ctc_123');

    expect(CustomToolCallInputDone::fake())
        ->input->toBe('print("hello world")')
        ->itemId->toBe('ctc_123');
});

test('streams compaction progress before the compaction item', function () {
    $stream = CreateStreamedResponse::fake(responseCompactionCompactingEvents());
    $events = iterator_to_array($stream->getIterator());

    expect(array_column($events, 'event'))->toBe([
        'response.compaction.compacting',
        'response.output_item.done',
    ]);

    expect($events[0]->response)
        ->toBeInstanceOf(CompactionCompacting::class)
        ->itemId->toBe('cmp_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->outputIndex->toBe(0)
        ->sequenceNumber->toBe(10);

    expect($events[0]->toArray())->toBe([
        'event' => 'response.compaction.compacting',
        'data' => [
            'type' => 'response.compaction.compacting',
            'item_id' => 'cmp_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
            'output_index' => 0,
            'sequence_number' => 10,
        ],
    ]);

    expect($events[1]->response->item)
        ->toBeInstanceOf(OutputCompaction::class)
        ->encryptedContent->toBe('encrypted_string_value');
});

test('fake compaction compacting event', function () {
    expect(CompactionCompacting::fake())
        ->type->toBe('response.compaction.compacting')
        ->itemId->toBe('cmp_123');
});

test('content part events keep reasoning text', function (string $type) {
    $attributes = [
        'type' => $type,
        'content_index' => 0,
        'item_id' => 'rs_test',
        'output_index' => 0,
        'sequence_number' => 1,
        'part' => ['text' => 'Let me think.', 'type' => 'reasoning_text'],
    ];

    $response = CreateStreamedResponse::from($attributes + ['__meta' => meta()]);

    expect($response)
        ->event->toBe($type)
        ->response->toBeInstanceOf(ContentPart::class)
        ->response->part->toBeInstanceOf(OutputReasoningText::class)
        ->response->part->text->toBe('Let me think.')
        ->and($response->toArray())->toBe(['event' => $type, 'data' => $attributes]);
})->with(['response.content_part.added', 'response.content_part.done']);

test('mcp events keep the item id and the output index', function (string $type) {
    $attributes = [
        'type' => $type,
        'sequence_number' => 12,
        'output_index' => 2,
        'item_id' => 'mcp_00b9cc7a23d047270068faa0e67fb0819fa9e21302c398e9ac',
    ];

    $response = CreateStreamedResponse::from($attributes + ['__meta' => meta()]);

    expect($response)
        ->response->outputIndex->toBe(2)
        ->response->itemId->toBe('mcp_00b9cc7a23d047270068faa0e67fb0819fa9e21302c398e9ac')
        ->and($response->toArray())->toBe(['event' => $type, 'data' => $attributes]);
})->with([
    'response.mcp_list_tools.completed',
    'response.mcp_list_tools.failed',
    'response.mcp_call.in_progress',
    'response.mcp_call.completed',
    'response.mcp_call.failed',
]);

test('mcp events without an item id and an output index still parse', function (string $type) {
    $attributes = ['type' => $type, 'sequence_number' => 12];

    $response = CreateStreamedResponse::from($attributes + ['__meta' => meta()]);

    expect($response->toArray())->toBe(['event' => $type, 'data' => $attributes]);
})->with(['response.mcp_list_tools.completed', 'response.mcp_call.completed']);

dataset('events with an optional sequence number', [
    'response.function_call_arguments.delta' => [['type' => 'response.function_call_arguments.delta', 'delta' => '{"city":', 'item_id' => 'fc_1', 'output_index' => 1]],
    'response.function_call_arguments.done' => [['type' => 'response.function_call_arguments.done', 'arguments' => '{"city":"Paris"}', 'item_id' => 'fc_1', 'output_index' => 1]],
    'response.reasoning_summary_part.added' => [['type' => 'response.reasoning_summary_part.added', 'item_id' => 'rs_1', 'output_index' => 0, 'part' => ['text' => '', 'type' => 'summary_text'], 'summary_index' => 0]],
    'response.reasoning_summary_part.done' => [['type' => 'response.reasoning_summary_part.done', 'item_id' => 'rs_1', 'output_index' => 0, 'part' => ['text' => 'Plan.', 'type' => 'summary_text'], 'summary_index' => 0]],
    'response.reasoning_summary_text.delta' => [['type' => 'response.reasoning_summary_text.delta', 'delta' => 'Plan', 'item_id' => 'rs_1', 'output_index' => 0, 'summary_index' => 0]],
    'response.reasoning_summary_text.done' => [['type' => 'response.reasoning_summary_text.done', 'item_id' => 'rs_1', 'output_index' => 0, 'summary_index' => 0, 'text' => 'Plan.']],
    'response.web_search_call.searching' => [['type' => 'response.web_search_call.searching', 'item_id' => 'ws_1', 'output_index' => 0]],
    'response.file_search_call.searching' => [['type' => 'response.file_search_call.searching', 'item_id' => 'fs_1', 'output_index' => 0]],
    'response.code_interpreter_call.interpreting' => [['type' => 'response.code_interpreter_call.interpreting', 'item_id' => 'ci_1', 'output_index' => 0]],
    'response.code_interpreter_call_code.delta' => [['type' => 'response.code_interpreter_call_code.delta', 'delta' => 'print(', 'item_id' => 'ci_1', 'output_index' => 0]],
    'response.code_interpreter_call_code.done' => [['type' => 'response.code_interpreter_call_code.done', 'code' => 'print(1)', 'item_id' => 'ci_1', 'output_index' => 0]],
    'response.output_text.annotation.added' => [['type' => 'response.output_text.annotation.added', 'annotation' => ['end_index' => 5, 'start_index' => 0, 'title' => 'Example', 'type' => 'url_citation', 'url' => 'https://example.com'], 'annotation_index' => 0, 'content_index' => 0, 'item_id' => 'msg_1', 'output_index' => 1]],
    'error' => [['type' => 'error', 'code' => 'server_error', 'message' => 'The server had an error.', 'param' => null]],
]);

test('events keep the sequence number needed to resume the stream', function (array $attributes) {
    $attributes['sequence_number'] = 7;

    $response = CreateStreamedResponse::from([...$attributes, '__meta' => meta()]);

    expect($response->response->sequenceNumber)->toBe(7)
        ->and($response->toArray())->toEqual(['event' => $attributes['type'], 'data' => $attributes]);
})->with('events with an optional sequence number');

test('events without a sequence number still parse', function (array $attributes) {
    $response = CreateStreamedResponse::from([...$attributes, '__meta' => meta()]);

    expect($response->response->sequenceNumber)->toBeNull()
        ->and($response->toArray())->toEqual(['event' => $attributes['type'], 'data' => $attributes]);
})->with('events with an optional sequence number');

test('throws on a missing event type', function () {
    CreateStreamedResponse::from(['__meta' => MetaInformation::from([])]);
})->throws(UnknownEventException::class, 'Missing event type in streamed response');

test('throws on a non-string event type', function () {
    CreateStreamedResponse::from(['type' => ['response.created'], '__meta' => MetaInformation::from([])]);
})->throws(UnknownEventException::class, 'Invalid event type in streamed response');

test('throws on an unknown event type', function () {
    CreateStreamedResponse::from(['type' => 'response.unknown', '__meta' => MetaInformation::from([])]);
})->throws(UnknownEventException::class, 'Unknown Responses streaming event: response.unknown');

test('output item done event with additional tools', function () {
    $response = CreateStreamedResponse::from([
        'type' => 'response.output_item.done',
        'output_index' => 2,
        'sequence_number' => 3,
        'item' => OutputAdditionalToolsFixture::ATTRIBUTES,
        '__meta' => meta(),
    ]);

    expect($response)
        ->event->toBe('response.output_item.done')
        ->response->toBeInstanceOf(OutputItem::class)
        ->response->item->toBeInstanceOf(OutputAdditionalTools::class);

    expect($response->toArray()['data']['item'])->toBe(OutputAdditionalToolsFixture::ATTRIBUTES);
});

test('output item done event with configuration update', function () {
    $response = CreateStreamedResponse::from([
        'type' => 'response.output_item.done',
        'output_index' => 2,
        'sequence_number' => 3,
        'item' => OutputConfigurationUpdateFixture::ATTRIBUTES,
        '__meta' => meta(),
    ]);

    expect($response)
        ->event->toBe('response.output_item.done')
        ->response->toBeInstanceOf(OutputItem::class)
        ->response->item->toBeInstanceOf(OutputConfigurationUpdate::class);

    expect($response->toArray()['data']['item'])->toBe(OutputConfigurationUpdateFixture::ATTRIBUTES);
});
