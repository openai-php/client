<?php

use OpenAI\Responses\Responses\Output\OutputVideoReadCall;

test('from', function () {
    $response = OutputVideoReadCall::from(outputVideoReadCall());

    expect($response)
        ->toBeInstanceOf(OutputVideoReadCall::class)
        ->type->toBe('video_read_call')
        ->callId->toBe('call_123')
        ->status->toBe('completed')
        ->startSeconds->toBe(1.5)
        ->endSeconds->toBe(3.25)
        ->modalities->toBe(['frames', 'audio'])
        ->frames->fps->toBe(2.5)
        ->frames->size->width->toBe(768)
        ->frames->crop->x->toBe(100)
        ->compression->toBe(0.05);
});

test('as array accessible', function () {
    $response = OutputVideoReadCall::from(outputVideoReadCall());

    expect($response['frames'])->toBe(outputVideoReadCall()['frames']);
});

test('to array', function () {
    $response = OutputVideoReadCall::from(outputVideoReadCall());

    expect($response->toArray())
        ->toBe(outputVideoReadCall());
});

test('from with only the required fields', function () {
    $attributes = ['type' => 'video_read_call', 'id' => 'vrc_123', 'call_id' => 'call_123', 'status' => 'in_progress'];

    expect(OutputVideoReadCall::from($attributes)->toArray())
        ->toBe($attributes);
});

test('fake', function () {
    $response = OutputVideoReadCall::fake();

    expect($response)
        ->toBeInstanceOf(OutputVideoReadCall::class);
});
