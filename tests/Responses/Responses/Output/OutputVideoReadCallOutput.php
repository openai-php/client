<?php

use OpenAI\Responses\Responses\Output\OutputVideoReadCallOutput;
use OpenAI\Responses\Responses\Output\Video\VideoMedia;

test('from', function () {
    $response = OutputVideoReadCallOutput::from(outputVideoReadCallOutput());

    expect($response)
        ->toBeInstanceOf(OutputVideoReadCallOutput::class)
        ->type->toBe('video_read_call_output')
        ->callId->toBe('call_123')
        ->output->toBeInstanceOf(VideoMedia::class)
        ->output->frames->toHaveCount(2)
        ->output->frames->{0}->timestampSeconds->toBe(1.5)
        ->output->audio->startSeconds->toBe(1.5);
});

test('as array accessible', function () {
    $response = OutputVideoReadCallOutput::from(outputVideoReadCallOutput());

    expect($response['output'])->toBe(outputVideoReadCallOutput()['output']);
});

test('to array', function () {
    $response = OutputVideoReadCallOutput::from(outputVideoReadCallOutput());

    expect($response->toArray())
        ->toBe(outputVideoReadCallOutput());
});

test('from with a diagnostic', function () {
    $attributes = [...outputVideoReadCallOutput(), 'output' => 'The requested interval is too long.'];

    $response = OutputVideoReadCallOutput::from($attributes);

    expect($response)
        ->output->toBe('The requested interval is too long.')
        ->and($response->toArray())->toBe($attributes);
});

test('from without output', function () {
    $attributes = outputVideoReadCallOutput();
    unset($attributes['output']);

    $response = OutputVideoReadCallOutput::from($attributes);

    expect($response)
        ->output->toBeNull()
        ->and($response->toArray())->toBe($attributes);
});

test('fake', function () {
    $response = OutputVideoReadCallOutput::fake();

    expect($response)
        ->toBeInstanceOf(OutputVideoReadCallOutput::class);
});
