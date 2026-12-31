<?php

use OpenAI\Responses\Responses\Output\OutputVideoMetadataCallOutput;
use OpenAI\Responses\Responses\Output\Video\VideoMetadata;

test('from', function () {
    $response = OutputVideoMetadataCallOutput::from(outputVideoMetadataCallOutput());

    expect($response)
        ->toBeInstanceOf(OutputVideoMetadataCallOutput::class)
        ->type->toBe('video_metadata_call_output')
        ->callId->toBe('call_meta')
        ->output->toBeInstanceOf(VideoMetadata::class)
        ->output->durationSeconds->toBe(12.5)
        ->output->hasAudio->toBeTrue();
});

test('as array accessible', function () {
    $response = OutputVideoMetadataCallOutput::from(outputVideoMetadataCallOutput());

    expect($response['output'])->toBe(outputVideoMetadataCallOutput()['output']);
});

test('to array', function () {
    $response = OutputVideoMetadataCallOutput::from(outputVideoMetadataCallOutput());

    expect($response->toArray())
        ->toBe(outputVideoMetadataCallOutput());
});

test('from with a diagnostic', function () {
    $attributes = [...outputVideoMetadataCallOutput(), 'output' => 'The video could not be opened.'];

    $response = OutputVideoMetadataCallOutput::from($attributes);

    expect($response)
        ->output->toBe('The video could not be opened.')
        ->and($response->toArray())->toBe($attributes);
});

test('fake', function () {
    $response = OutputVideoMetadataCallOutput::fake();

    expect($response)
        ->toBeInstanceOf(OutputVideoMetadataCallOutput::class);
});
