<?php

use OpenAI\Responses\Chat\CreateResponseUsage;
use OpenAI\Responses\Chat\CreateStreamedResponse;
use OpenAI\Responses\Chat\CreateStreamedResponseChoice;

test('from', function () {
    $completion = CreateStreamedResponse::from(chatCompletionStreamFirstChunk());

    expect($completion)
        ->toBeInstanceOf(CreateStreamedResponse::class)
        ->id->toBe('chatcmpl-6wdIE4DsUtqf1srdMTsfkJp0VWZgz')
        ->object->toBe('chat.completion.chunk')
        ->created->toBe(1679432086)
        ->model->toBe('gpt-4-0314')
        ->choices->toBeArray()->toHaveCount(1)
        ->choices->each->toBeInstanceOf(CreateStreamedResponseChoice::class);
});

test('from without id', function () {
    $completion = CreateStreamedResponse::from(chatCompletionStreamFirstChunkWithoutId());

    expect($completion)
        ->toBeInstanceOf(CreateStreamedResponse::class)
        ->id->toBeNull()
        ->object->toBe('chat.completion.chunk')
        ->created->toBe(1679432086)
        ->model->toBe('gpt-4-0314')
        ->choices->toBeArray()->toHaveCount(1)
        ->choices->each->toBeInstanceOf(CreateStreamedResponseChoice::class);
});

test('from without object and model', function () {
    $completion = CreateStreamedResponse::from(chatCompletionStreamChunkWithoutObjectAndModel());

    expect($completion)
        ->toBeInstanceOf(CreateStreamedResponse::class)
        ->id->toBe('cha000b2c02@dx198a6451bd69a4b532')
        ->object->toBeNull()
        ->created->toBe(1755136204)
        ->model->toBeNull()
        ->choices->toBeArray()->toHaveCount(1)
        ->choices->each->toBeInstanceOf(CreateStreamedResponseChoice::class)
        ->and($completion->toArray())->toBe(chatCompletionStreamChunkWithoutObjectAndModel());
});

test('from without choices and created', function () {
    $completion = CreateStreamedResponse::from(chatCompletionStreamSourcesChunk());

    expect($completion)
        ->toBeInstanceOf(CreateStreamedResponse::class)
        ->id->toBeNull()
        ->created->toBeNull()
        ->choices->toBe([])
        ->usage->toBeNull()
        ->and($completion->toArray())->toBe(['choices' => []]);
});

test('from with system fingerprint', function () {
    $completion = CreateStreamedResponse::from(chatCompletionStreamFirstChunkWithSystemFingerprint());

    expect($completion)
        ->toBeInstanceOf(CreateStreamedResponse::class)
        ->systemFingerprint->toBe('fp_44709d6fcb')
        ->and($completion->toArray())->toBe(chatCompletionStreamFirstChunkWithSystemFingerprint());
});

test('from without system fingerprint', function () {
    $completion = CreateStreamedResponse::from(chatCompletionStreamFirstChunk());

    expect($completion->systemFingerprint)->toBeNull();
});

test('from with service tier', function () {
    $completion = CreateStreamedResponse::from(chatCompletionStreamFirstChunkWithServiceTier());

    expect($completion)
        ->toBeInstanceOf(CreateStreamedResponse::class)
        ->serviceTier->toBe('default')
        ->and($completion->toArray())->toBe(chatCompletionStreamFirstChunkWithServiceTier());
});

test('from without service tier', function () {
    $completion = CreateStreamedResponse::from(chatCompletionStreamFirstChunk());

    expect($completion->serviceTier)->toBeNull();
});

test('from usage chunk', function () {
    $completion = CreateStreamedResponse::from(chatCompletionStreamUsageChunk());

    expect($completion)
        ->toBeInstanceOf(CreateStreamedResponse::class)
        ->id->toBe('chatcmpl-6wdIE4DsUtqf1srdMTsfkJp0VWZgz')
        ->object->toBe('chat.completion.chunk')
        ->created->toBe(1679432086)
        ->model->toBe('gpt-4-0314')
        ->choices->toBeArray()->toHaveCount(0)
        ->usage->toBeInstanceOf(CreateResponseUsage::class)
        ->usage->promptTokens->toBe(9)
        ->usage->completionTokens->toBe(12)
        ->usage->totalTokens->toBe(21);
});

test('as array accessible', function () {
    $completion = CreateStreamedResponse::from(chatCompletionStreamFirstChunk());

    expect($completion['id'])->toBe('chatcmpl-6wdIE4DsUtqf1srdMTsfkJp0VWZgz');
});

test('to array', function () {
    $completion = CreateStreamedResponse::from(chatCompletionStreamFirstChunk());

    expect($completion->toArray())
        ->toBeArray()
        ->toBe(chatCompletionStreamFirstChunk());
});

test('fake', function () {
    $response = CreateStreamedResponse::fake();

    expect($response->getIterator()->current())
        ->id->toBe('chatcmpl-6yo21W6LVo8Tw2yBf7aGf2g17IeIl');
});

test('fake with override', function () {
    $response = CreateStreamedResponse::fake(chatCompletionStream());

    expect($response->getIterator()->current())
        ->id->toBe('chatcmpl-6wdIE4DsUtqf1srdMTsfkJp0VWZgz');
});

test('fake with ping', function () {
    $response = CreateStreamedResponse::fake(chatCompletionStreamPing());

    expect($response->getIterator()->current())
        ->id->toBe('msg_0111RgCFCqN68mJbev6Rq1cz');
});

test('from and to array of the moderation chunk', function () {
    $attributes = [
        'id' => 'chatcmpl-EJiHvYdVHtPY1spREeUfkCzVfEk3k',
        'object' => 'chat.completion.chunk',
        'created' => 1788367183,
        'model' => 'gpt-5-2025-08-07',
        'choices' => [],
        'moderation' => chatModeration(),
    ];

    $chunk = CreateStreamedResponse::from($attributes);

    expect($chunk->moderation->input->results[0]->flagged)->toBeTrue();
    expect($chunk->toArray())->toEqual($attributes);
});
