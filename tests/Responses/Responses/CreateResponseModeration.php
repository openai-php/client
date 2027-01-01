<?php

use OpenAI\Responses\Moderations\ModerationError;
use OpenAI\Responses\Moderations\ModerationResult;
use OpenAI\Responses\Responses\CreateResponseModeration;

test('from and to array', function () {
    $moderation = CreateResponseModeration::from(responseModeration());

    expect($moderation)
        ->input->toBeInstanceOf(ModerationResult::class)
        ->output->toBeInstanceOf(ModerationError::class);

    expect($moderation->toArray())
        ->toEqual(responseModeration());
});

test('from and to array with an error for the input', function () {
    $attributes = ['input' => responseModeration()['output'], 'output' => responseModeration()['input']];

    $moderation = CreateResponseModeration::from($attributes);

    expect($moderation)
        ->input->toBeInstanceOf(ModerationError::class)
        ->output->toBeInstanceOf(ModerationResult::class);

    expect($moderation->toArray())
        ->toEqual($attributes);
});
