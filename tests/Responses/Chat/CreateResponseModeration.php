<?php

use OpenAI\Responses\Chat\CreateResponseModeration;
use OpenAI\Responses\Chat\CreateResponseModerationResults;
use OpenAI\Responses\Moderations\ModerationError;
use OpenAI\Responses\Moderations\ModerationResult;

test('from and to array', function () {
    $moderation = CreateResponseModeration::from(chatModeration());

    expect($moderation)
        ->input->toBeInstanceOf(CreateResponseModerationResults::class)
        ->output->toBeInstanceOf(ModerationError::class);

    expect($moderation->input)
        ->type->toBe('moderation_results')
        ->model->toBe('omni-moderation-latest')
        ->results->toHaveCount(1)
        ->results->each->toBeInstanceOf(ModerationResult::class);

    expect($moderation->toArray())
        ->toEqual(chatModeration());
});

test('from and to array with an error for the input', function () {
    $attributes = ['input' => chatModeration()['output'], 'output' => chatModeration()['input']];

    $moderation = CreateResponseModeration::from($attributes);

    expect($moderation)
        ->input->toBeInstanceOf(ModerationError::class)
        ->output->toBeInstanceOf(CreateResponseModerationResults::class);

    expect($moderation->toArray())
        ->toEqual($attributes);
});
