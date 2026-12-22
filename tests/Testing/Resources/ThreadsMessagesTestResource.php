<?php

use OpenAI\Resources\ThreadsMessages;
use OpenAI\Responses\Threads\Messages\ThreadMessageDeleteResponse;
use OpenAI\Responses\Threads\Messages\ThreadMessageListResponse;
use OpenAI\Responses\Threads\Messages\ThreadMessageResponse;
use OpenAI\Testing\ClientFake;

it('records a thread message create request', function (): void {
    $fake = new ClientFake([
        ThreadMessageResponse::fake(),
    ]);

    $fake->threads()->messages()->create('thread_tKFLqzRN9n7MnyKKvc1Q7868', [
        'role' => 'user',
        'content' => 'What is the sum of 5 and 7?',
    ]);

    $fake->assertSent(ThreadsMessages::class, function ($method, $threadId, $parameters): bool {
        return $method === 'create' &&
            $threadId === 'thread_tKFLqzRN9n7MnyKKvc1Q7868' &&
            $parameters['role'] === 'user' &&
            $parameters['content'] === 'What is the sum of 5 and 7?';
    });
});

it('records a thread message retrieve request', function (): void {
    $fake = new ClientFake([
        ThreadMessageResponse::fake(),
    ]);

    $fake->threads()->messages()->retrieve(
        threadId: 'thread_tKFLqzRN9n7MnyKKvc1Q7868',
        messageId: 'msg_SKYwvF3zcigxthfn6F4hnpdU',
    );

    $fake->assertSent(ThreadsMessages::class, function ($method, $threadId, $messageId): bool {
        return $method === 'retrieve' &&
            $threadId === 'thread_tKFLqzRN9n7MnyKKvc1Q7868' &&
            $messageId === 'msg_SKYwvF3zcigxthfn6F4hnpdU';
    });
});

it('records a thread message modify request', function (): void {
    $fake = new ClientFake([
        ThreadMessageResponse::fake(),
    ]);

    $fake->threads()->messages()->modify(
        threadId: 'thread_tKFLqzRN9n7MnyKKvc1Q7868',
        messageId: 'msg_SKYwvF3zcigxthfn6F4hnpdU',
        parameters: [
            'metadata' => [
                'name' => 'My new message name',
            ],
        ],
    );

    $fake->assertSent(ThreadsMessages::class, function ($method, $threadId, $messageId, $parameters): bool {
        return $method === 'modify' &&
            $threadId === 'thread_tKFLqzRN9n7MnyKKvc1Q7868' &&
            $messageId === 'msg_SKYwvF3zcigxthfn6F4hnpdU' &&
            $parameters['metadata'] === [
                'name' => 'My new message name',
            ];
    });
});

it('records a thread message delete request', function (): void {
    $fake = new ClientFake([
        ThreadMessageDeleteResponse::fake(),
    ]);

    $fake->threads()->messages()->delete('thread_tKFLqzRN9n7MnyKKvc1Q7868', 'msg_KNsDDwE41BUAHhcPNpDkdHWZ');

    $fake->assertSent(ThreadsMessages::class, function ($method, $threadId, $messageId): bool {
        return $method === 'delete' &&
            $threadId === 'thread_tKFLqzRN9n7MnyKKvc1Q7868' &&
            $messageId === 'msg_KNsDDwE41BUAHhcPNpDkdHWZ';
    });
});

it('records a thread message list request', function (): void {
    $fake = new ClientFake([
        ThreadMessageListResponse::fake(),
    ]);

    $fake->threads()->messages()->list('thread_tKFLqzRN9n7MnyKKvc1Q7868', [
        'limit' => 10,
    ]);

    $fake->assertSent(ThreadsMessages::class, function ($method, $threadId, $parameters): bool {
        return $method === 'list' &&
            $threadId === 'thread_tKFLqzRN9n7MnyKKvc1Q7868' &&
            $parameters['limit'] === 10;
    });
});
