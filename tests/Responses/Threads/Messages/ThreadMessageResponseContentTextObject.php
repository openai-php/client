<?php

use OpenAI\Responses\Threads\Messages\ThreadMessageResponseContentText;
use OpenAI\Responses\Threads\Messages\ThreadMessageResponseContentTextObject;

test('from', function (): void {
    $result = ThreadMessageResponseContentTextObject::from(threadMessageResource()['content'][0]);

    expect($result)
        ->type->toBe('text')
        ->text->toBeInstanceOf(ThreadMessageResponseContentText::class);
});

test('as array accessible', function (): void {
    $result = ThreadMessageResponseContentTextObject::from(threadMessageResource()['content'][0]);

    expect($result['type'])
        ->toBe('text');
});

test('to array', function (): void {
    $result = ThreadMessageResponseContentTextObject::from(threadMessageResource()['content'][0]);

    expect($result->toArray())
        ->toBe(threadMessageResource()['content'][0]);
});
