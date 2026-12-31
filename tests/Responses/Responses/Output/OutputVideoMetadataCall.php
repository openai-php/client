<?php

use OpenAI\Responses\Responses\Output\OutputVideoMetadataCall;

test('from', function () {
    $response = OutputVideoMetadataCall::from(outputVideoMetadataCall());

    expect($response)
        ->toBeInstanceOf(OutputVideoMetadataCall::class)
        ->type->toBe('video_metadata_call')
        ->id->toBe('vmc_123')
        ->callId->toBe('call_meta')
        ->execution->toBe('client')
        ->fileId->toBeNull()
        ->videoId->toBe('checkout');
});

test('as array accessible', function () {
    $response = OutputVideoMetadataCall::from(outputVideoMetadataCall());

    expect($response['video_id'])->toBe(outputVideoMetadataCall()['video_id']);
});

test('to array', function () {
    $response = OutputVideoMetadataCall::from(outputVideoMetadataCall());

    expect($response->toArray())
        ->toBe(outputVideoMetadataCall());
});

test('fake', function () {
    $response = OutputVideoMetadataCall::fake();

    expect($response)
        ->toBeInstanceOf(OutputVideoMetadataCall::class);
});
