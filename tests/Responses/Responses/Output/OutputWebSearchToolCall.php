<?php

use OpenAI\Responses\Responses\Output\OutputWebSearchToolCall;
use OpenAI\Responses\Responses\Output\OutputWebSearchToolCallImageResult;
use OpenAI\Responses\Responses\Output\OutputWebSearchToolCallTextResult;
use OpenAI\Responses\Responses\Output\WebSearch\OutputWebSearchAction;

test('from with full action', function () {
    $response = OutputWebSearchToolCall::from(outputWebSearchToolCall());

    expect($response)
        ->toBeInstanceOf(OutputWebSearchToolCall::class)
        ->id->toBe('ws_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->status->toBe('completed')
        ->type->toBe('web_search_call')
        ->action->toBeInstanceOf(OutputWebSearchAction::class)
        ->action->query->toBe('what was a positive news story from today?')
        ->action->sources->toBeArray()
        ->action->sources->toHaveCount(2)
        ->results->toBeArray()
        ->results->toHaveCount(1);

    // Ensure first source is parsed correctly
    expect($response->action->sources[0])
        ->type->toBe('url')
        ->url->toBe('https://example.com/news/positive-story');

    expect($response->results[0])
        ->toBeInstanceOf(OutputWebSearchToolCallImageResult::class)
        ->type->toBe('image_result')
        ->imageUrl->toBe('https://example.com/images/positive-story.jpg')
        ->thumbnailUrl->toBe('https://example.com/images/positive-story-thumbnail.jpg')
        ->sourceWebsiteUrl->toBe('https://example.com/news/positive-story')
        ->caption->toBe('A positive news story');
});

test('as array accessible', function () {
    $response = OutputWebSearchToolCall::from(outputWebSearchToolCall());

    expect($response['id'])->toBe('ws_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c');
});

test('to array with full action', function () {
    $response = OutputWebSearchToolCall::from(outputWebSearchToolCall());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(outputWebSearchToolCall());
});

test('from without action', function () {
    $payload = outputWebSearchToolCall();
    unset($payload['action']);

    $response = OutputWebSearchToolCall::from($payload);

    expect($response)
        ->toBeInstanceOf(OutputWebSearchToolCall::class)
        ->id->toBe('ws_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->status->toBe('completed')
        ->type->toBe('web_search_call')
        ->action->toBeNull();

    expect($response->toArray())
        ->toBeArray()
        ->toBe($payload)
        ->not->toHaveKey('action');
});

test('from without results', function () {
    $payload = outputWebSearchToolCall();
    unset($payload['results']);

    $response = OutputWebSearchToolCall::from($payload);

    expect($response)
        ->toBeInstanceOf(OutputWebSearchToolCall::class)
        ->results->toBeNull();

    expect($response->toArray())
        ->toBeArray()
        ->toBe($payload)
        ->not->toHaveKey('results');
});

test('from result without optional fields', function () {
    $payload = outputWebSearchToolCall();
    unset($payload['results'][0]['thumbnail_url'], $payload['results'][0]['caption']);

    $response = OutputWebSearchToolCall::from($payload);

    expect($response->results[0])
        ->toBeInstanceOf(OutputWebSearchToolCallImageResult::class)
        ->thumbnailUrl->toBeNull()
        ->caption->toBeNull();

    expect($response->toArray())
        ->toBeArray()
        ->toBe($payload);
});

test('from with text search result', function () {
    $payload = outputWebSearchToolCall();
    $payload['results'] = [
        [
            'type' => 'text_result',
            'title' => 'A positive news story',
            'url' => 'https://example.com/news/positive-story',
            'snippet' => 'A short summary of the positive news story.',
        ],
    ];

    $response = OutputWebSearchToolCall::from($payload);

    expect($response->results[0])
        ->toBeInstanceOf(OutputWebSearchToolCallTextResult::class)
        ->type->toBe('text_result')
        ->title->toBe('A positive news story')
        ->url->toBe('https://example.com/news/positive-story')
        ->snippet->toBe('A short summary of the positive news story.');

    expect($response->toArray())
        ->toBeArray()
        ->toBe($payload);
});

test('from with action but without query', function () {
    $payload = outputWebSearchToolCall();
    unset($payload['action']['query']);

    $response = OutputWebSearchToolCall::from($payload);

    expect($response)
        ->toBeInstanceOf(OutputWebSearchToolCall::class)
        ->action->toBeInstanceOf(OutputWebSearchAction::class)
        ->action->query->toBeNull()
        ->action->sources->toHaveCount(2);

    $array = $response->toArray();
    expect($array)
        ->toBeArray()
        ->toBe($payload);

    expect($array['action'])
        ->toBeArray()
        ->not->toHaveKey('query');
});

test('from with action but without query & sources', function () {
    $payload = outputWebSearchToolCall();
    unset($payload['action']['query']);
    unset($payload['action']['sources']);

    $response = OutputWebSearchToolCall::from($payload);

    expect($response)
        ->toBeInstanceOf(OutputWebSearchToolCall::class)
        ->action->toBeInstanceOf(OutputWebSearchAction::class)
        ->action->query->toBeNull()
        ->action->sources->toBeNull();

    $array = $response->toArray();
    expect($array)
        ->toBeArray()
        ->toBe($payload);

    expect($array['action'])
        ->toBeArray()
        ->not->toHaveKey('query')
        ->not->toHaveKey('sources');
});

test('from with source without url', function () {
    $payload = outputWebSearchToolCall();
    $payload['action']['sources'] = [
        ['type' => 'url'],
    ];

    $response = OutputWebSearchToolCall::from($payload);

    expect($response)
        ->toBeInstanceOf(OutputWebSearchToolCall::class)
        ->action->sources->toHaveCount(1);

    expect($response->action->sources[0])
        ->type->toBe('url')
        ->url->toBeNull();
});

test('from with multiple queries', function () {
    $payload = outputWebSearchToolCall();
    $payload['action']['queries'] = ['positive news today', 'good news today'];

    $response = OutputWebSearchToolCall::from($payload);

    expect($response->action)
        ->queries->toBe(['positive news today', 'good news today'])
        ->url->toBeNull()
        ->pattern->toBeNull();

    expect($response->toArray())
        ->toBe($payload);
});

test('from with an open page action', function () {
    $payload = outputWebSearchToolCall();
    $payload['action'] = [
        'type' => 'open_page',
        'url' => 'https://example.com/news/positive-story',
    ];

    $response = OutputWebSearchToolCall::from($payload);

    expect($response->action)
        ->type->toBe('open_page')
        ->url->toBe('https://example.com/news/positive-story');

    expect($response->toArray())
        ->toBe($payload);
});

test('from with a find in page action', function () {
    $payload = outputWebSearchToolCall();
    $payload['action'] = [
        'type' => 'find_in_page',
        'url' => 'https://example.com/news/positive-story',
        'pattern' => 'positive',
    ];

    $response = OutputWebSearchToolCall::from($payload);

    expect($response->action)
        ->type->toBe('find_in_page')
        ->url->toBe('https://example.com/news/positive-story')
        ->pattern->toBe('positive');

    expect($response->toArray())
        ->toBe($payload);
});

test('search sources with a name instead of a url', function () {
    $payload = outputWebSearchToolCall();
    $payload['action']['sources'] = [
        ['type' => 'api', 'name' => 'oai-weather'],
        ['type' => 'url', 'url' => 'https://example.com/weather'],
    ];

    $response = OutputWebSearchToolCall::from($payload);

    expect($response->action->sources[0])
        ->type->toBe('api')
        ->url->toBeNull()
        ->name->toBe('oai-weather')
        ->and($response->action->sources[1])
        ->type->toBe('url')
        ->url->toBe('https://example.com/weather')
        ->name->toBeNull()
        ->and($response->toArray()['action']['sources'])
        ->toBe([
            ['type' => 'api', 'url' => null, 'name' => 'oai-weather'],
            ['type' => 'url', 'url' => 'https://example.com/weather'],
        ]);
});
