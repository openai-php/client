<?php

use OpenAI\Resources\Chat;
use OpenAI\Resources\ChatMessages;
use OpenAI\Responses\Chat\CreateResponse;
use OpenAI\Responses\Chat\CreateStreamedResponse;
use OpenAI\Responses\Chat\DeleteResponse;
use OpenAI\Responses\Chat\ListMessagesResponse;
use OpenAI\Responses\Chat\ListResponse;
use OpenAI\Testing\ClientFake;

it('records a chat create request', function (): void {
    $fake = new ClientFake([
        CreateResponse::fake(),
    ]);

    $fake->chat()->create([
        'model' => 'gpt-3.5-turbo',
        'messages' => [
            ['role' => 'user', 'content' => 'Hello!'],
        ],
    ]);

    $fake->assertSent(Chat::class, function ($method, $parameters): bool {
        return $method === 'create' &&
            $parameters['model'] === 'gpt-3.5-turbo' &&
            $parameters['messages'][0]['role'] === 'user' &&
            $parameters['messages'][0]['content'] === 'Hello!';
    });
});

it('records a streamed create create request', function (): void {
    $fake = new ClientFake([
        CreateStreamedResponse::fake(),
    ]);

    $fake->chat()->createStreamed([
        'model' => 'gpt-3.5-turbo',
        'messages' => [
            ['role' => 'user', 'content' => 'Hello!'],
        ],
    ]);

    $fake->assertSent(Chat::class, function ($method, $parameters): bool {
        return $method === 'createStreamed' &&
            $parameters['model'] === 'gpt-3.5-turbo' &&
            $parameters['messages'][0]['role'] === 'user' &&
            $parameters['messages'][0]['content'] === 'Hello!';
    });
});

it('records a chat list request', function (): void {
    $fake = new ClientFake([
        ListResponse::fake(),
    ]);

    $fake->chat()->list([
        'model' => 'gpt-4o',
    ]);

    $fake->assertSent(Chat::class, function ($method, $parameters): bool {
        return $method === 'list' &&
            $parameters['model'] === 'gpt-4o';
    });
});

it('records a chat retrieve request', function (): void {
    $fake = new ClientFake([
        CreateResponse::fake(),
    ]);

    $fake->chat()->retrieve('chatcmpl-123');

    $fake->assertSent(Chat::class, function ($method, $completionId): bool {
        return $method === 'retrieve' &&
            $completionId === 'chatcmpl-123';
    });
});

it('records a chat update request', function (): void {
    $fake = new ClientFake([
        CreateResponse::fake(),
    ]);

    $fake->chat()->update('chatcmpl-123', [
        'metadata' => ['topic' => 'greeting'],
    ]);

    $fake->assertSent(Chat::class, function ($method, $completionId, $parameters): bool {
        return $method === 'update' &&
            $completionId === 'chatcmpl-123' &&
            $parameters['metadata']['topic'] === 'greeting';
    });
});

it('records a chat delete request', function (): void {
    $fake = new ClientFake([
        DeleteResponse::fake(),
    ]);

    $fake->chat()->delete('chatcmpl-123');

    $fake->assertSent(Chat::class, function ($method, $completionId): bool {
        return $method === 'delete' &&
            $completionId === 'chatcmpl-123';
    });
});

it('records a chat messages list request', function (): void {
    $fake = new ClientFake([
        ListMessagesResponse::fake(),
    ]);

    $fake->chat()->messages()->list('chatcmpl-123', ['limit' => 10]);

    $fake->assertSent(ChatMessages::class, function ($method, $completionId, $parameters): bool {
        return $method === 'list' &&
            $completionId === 'chatcmpl-123' &&
            $parameters['limit'] === 10;
    });
});
