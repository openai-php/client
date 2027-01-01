<?php

use OpenAI\Responses\Moderations\ModerationError;

test('from and to array', function () {
    $result = ModerationError::from(inlineModerationError());

    expect($result)
        ->type->toBe('error')
        ->code->toBe('server_error')
        ->message->toBe('The output could not be moderated.');

    expect($result->toArray())
        ->toBe(inlineModerationError());
});
