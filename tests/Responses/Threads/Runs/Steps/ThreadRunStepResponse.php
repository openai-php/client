<?php

use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\Threads\Runs\Steps\ThreadRunStepResponse;
use OpenAI\Responses\Threads\Runs\Steps\ThreadRunStepResponseMessageCreationStepDetails;
use OpenAI\Responses\Threads\Runs\Steps\ThreadRunStepResponseToolCallsStepDetails;
use OpenAI\Responses\Threads\Runs\Steps\ThreadRunStepResponseUsage;

test('from', function (): void {
    $result = ThreadRunStepResponse::from(threadRunStepResource(), meta());

    expect($result)
        ->id->toBe('step_1spQXgbAabXFm1YXrwiGIMUz')
        ->object->toBe('thread.run.step')
        ->createdAt->toBe(1699564106)
        ->runId->toBe('run_fYijubpOJsKDnvtACWBS8C8r')
        ->assistantId->toBe('asst_EopvUEMh90bxkNRYEYM81Orc')
        ->threadId->toBe('thread_3WdOgtVuhD8aUIEx774Whkvo')
        ->type->toBe('message_creation')
        ->status->toBe('completed')
        ->cancelledAt->toBeNull()
        ->completedAt->toBe(1699564119)
        ->expiresAt->toBeNull()
        ->failedAt->toBeNull()
        ->last_error->toBeNull()
        ->stepDetails->toBeInstanceOf(ThreadRunStepResponseMessageCreationStepDetails::class)
        ->metadata->toBe([])
        ->meta()->toBeInstanceOf(MetaInformation::class)
        ->usage->toBeInstanceOf(ThreadRunStepResponseUsage::class);
});

test('from resource with submit tool outputs', function (): void {
    $result = ThreadRunStepResponse::from(threadRunStepWithCodeInterpreterOutputResource(), meta());

    expect($result)
        ->id->toBe('step_1spQXgbAabXFm1YXrwiGIMUz')
        ->object->toBe('thread.run.step')
        ->createdAt->toBe(1699564106)
        ->runId->toBe('run_fYijubpOJsKDnvtACWBS8C8r')
        ->assistantId->toBe('asst_EopvUEMh90bxkNRYEYM81Orc')
        ->threadId->toBe('thread_3WdOgtVuhD8aUIEx774Whkvo')
        ->type->toBe('message_creation')
        ->status->toBe('completed')
        ->cancelledAt->toBeNull()
        ->completedAt->toBe(1699564119)
        ->expiresAt->toBeNull()
        ->failedAt->toBeNull()
        ->last_error->toBeNull()
        ->stepDetails->toBeInstanceOf(ThreadRunStepResponseToolCallsStepDetails::class)
        ->metadata->toBe([
            'name' => 'the step name',
        ])
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('as array accessible', function (): void {
    $result = ThreadRunStepResponse::from(threadRunStepResource(), meta());

    expect($result['id'])
        ->toBe('step_1spQXgbAabXFm1YXrwiGIMUz');
});

test('to array', function (): void {
    $result = ThreadRunStepResponse::from(threadRunStepResource(), meta());

    expect($result->toArray())
        ->toBe(threadRunStepResource());
});

test('to array with metadata', function (): void {
    $result = ThreadRunStepResponse::from([...threadRunStepResource(), 'metadata' => ['name' => 'foo']], meta());

    expect($result->toArray())
        ->toBe([...threadRunStepResource(), 'metadata' => ['name' => 'foo']]);
});

test('fake', function (): void {
    $response = ThreadRunStepResponse::fake();

    expect($response)
        ->id->toBe('step_1spQXgbAabXFm1YXrwiGIMUz');
});

test('fake with override', function (): void {
    $response = ThreadRunStepResponse::fake([
        'id' => 'step_1234',
    ]);

    expect($response)
        ->id->toBe('step_1234');
});
