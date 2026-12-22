<?php

use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\Threads\Messages\ThreadMessageResponse;
use OpenAI\Responses\Threads\Messages\ThreadMessageResponseAttachment;
use OpenAI\Responses\Threads\Messages\ThreadMessageResponseContentImageFileObject;
use OpenAI\Responses\Threads\Messages\ThreadMessageResponseContentImageUrlObject;
use OpenAI\Responses\Threads\Messages\ThreadMessageResponseContentTextObject;

test('from', function (): void {
    $result = ThreadMessageResponse::from(threadMessageResource(), meta());

    expect($result)
        ->id->toBe('msg_KNsDDwE41BUAHhcPNpDkdHWZ')
        ->object->toBe('thread.message')
        ->createdAt->toBe(1699623839)
        ->threadId->toBe('thread_agvtHUGezjTCt4SKgQg0NJ2Y')
        ->role->toBe('user')
        ->content->toBeArray()
        ->content->{0}->toBeInstanceOf(ThreadMessageResponseContentTextObject::class)
        ->content->{1}->toBeInstanceOf(ThreadMessageResponseContentImageFileObject::class)
        ->content->{2}->toBeInstanceOf(ThreadMessageResponseContentImageUrlObject::class)
        ->attachments->toBeArray()
        ->attachments->{0}->toBeInstanceOf(ThreadMessageResponseAttachment::class)
        ->assistantId->toBeNull()
        ->runId->toBeNull()
        ->metadata->toBe([])
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('as array accessible', function (): void {
    $result = ThreadMessageResponse::from(threadMessageResource(), meta());

    expect($result['id'])
        ->toBe('msg_KNsDDwE41BUAHhcPNpDkdHWZ');
});

test('to array', function (): void {
    $result = ThreadMessageResponse::from(threadMessageResource(), meta());

    expect($result->toArray())
        ->toBe(threadMessageResource());
});

test('fake', function (): void {
    $response = ThreadMessageResponse::fake();

    expect($response)
        ->id->toBe('msg_KNsDDwE41BUAHhcPNpDkdHWZ');
});

test('fake with override', function (): void {
    $response = ThreadMessageResponse::fake([
        'id' => 'msg_1234',
    ]);

    expect($response)
        ->id->toBe('msg_1234');
});
