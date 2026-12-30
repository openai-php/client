<?php

use OpenAI\Resources\Responses;
use OpenAI\Resources\ResponsesInputTokens;
use OpenAI\Responses\Responses\CompactedResponse;
use OpenAI\Responses\Responses\CreateResponse;
use OpenAI\Responses\Responses\DeleteResponse;
use OpenAI\Responses\Responses\InputTokenCountResponse;
use OpenAI\Responses\Responses\ListInputItems;
use OpenAI\Responses\Responses\RetrieveResponse;
use OpenAI\Testing\ClientFake;

it('records a response create request', function () {
    $fake = new ClientFake([
        CreateResponse::fake(),
    ]);

    $fake->responses()->create([
        'model' => 'gpt-4o-mini',
        'tools' => [
            [
                'type' => 'web_search_preview',
            ],
        ],
        'input' => 'what was a positive news story from today?',
    ]);

    $fake->assertSent(Responses::class, function ($method, $parameters): bool {
        return $method === 'create' &&
            $parameters['model'] === 'gpt-4o-mini' &&
            $parameters['tools'] === [
                [
                    'type' => 'web_search_preview',
                ],
            ] &&
            $parameters['input'] === 'what was a positive news story from today?';
    });
});

it('records a response retrieve request', function () {
    $fake = new ClientFake([
        RetrieveResponse::fake(),
    ]);

    $fake->responses()->retrieve('asst_SMzoVX8XmCZEg1EbMHoAm8tc');

    $fake->assertSent(Responses::class, function ($method, $responseId): bool {
        return $method === 'retrieve' &&
            $responseId === 'asst_SMzoVX8XmCZEg1EbMHoAm8tc';
    });
});

it('records a response retrieve request with parameters', function () {
    $fake = new ClientFake([
        RetrieveResponse::fake(),
    ]);

    $id = 'resp_67ccf18ef5fc8190b16dbee19bc54e5f087bb177ab789d5c';
    $parameters = ['include' => ['web_search_call.action.sources']];

    $fake->responses()->retrieve($id, parameters: $parameters);

    $fake->assertSent(Responses::class, function ($method, $responseId, $options) use ($id, $parameters): bool {
        return $method === 'retrieve' &&
            $responseId === $id &&
            $options === $parameters;
    });
});

it('records a response cancel request', function () {
    $fake = new ClientFake([
        RetrieveResponse::fake(),
    ]);

    $fake->responses()->cancel('asst_SMzoVX8XmCZEg1EbMHoAm8tc');

    $fake->assertSent(Responses::class, function ($method, $responseId): bool {
        return $method === 'cancel' &&
            $responseId === 'asst_SMzoVX8XmCZEg1EbMHoAm8tc';
    });
});

it('records a response delete request', function () {
    $fake = new ClientFake([
        DeleteResponse::fake(),
    ]);

    $fake->responses()->delete('asst_SMzoVX8XmCZEg1EbMHoAm8tc');

    $fake->assertSent(Responses::class, function ($method, $responseId): bool {
        return $method === 'delete' &&
            $responseId === 'asst_SMzoVX8XmCZEg1EbMHoAm8tc';
    });
});

it('records a response list request', function () {
    $fake = new ClientFake([
        ListInputItems::fake(),
    ]);

    $fake->responses()->list('asst_SMzoVX8XmCZEg1EbMHoAm8tc');

    $fake->assertSent(Responses::class, function ($method, $responseId): bool {
        return $method === 'list' &&
            $responseId === 'asst_SMzoVX8XmCZEg1EbMHoAm8tc';
    });
});

it('records a response compact request', function () {
    $fake = new ClientFake([
        CompactedResponse::fake(),
    ]);

    $fake->responses()->compact([
        'model' => 'gpt-5.1-codex-max',
        'previous_response_id' => 'resp_67ccf18ef5fc8190b16dbee19bc54e5f087bb177ab789d5c',
    ]);

    $fake->assertSent(Responses::class, function ($method, $parameters): bool {
        return $method === 'compact' &&
            $parameters['model'] === 'gpt-5.1-codex-max';
    });
});

it('records an input tokens count request', function () {
    $fake = new ClientFake([
        InputTokenCountResponse::fake(),
    ]);

    $fake->responses()->inputTokens()->count([
        'model' => 'gpt-5',
        'input' => 'Tell me a joke.',
    ]);

    $fake->assertSent(ResponsesInputTokens::class, function ($method, $parameters): bool {
        return $method === 'count' &&
            $parameters['model'] === 'gpt-5' &&
            $parameters['input'] === 'Tell me a joke.';
    });
});
