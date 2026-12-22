<?php

use OpenAI\Responses\Threads\Messages\ThreadMessageResponseContentImageUrl;

test('from', function (): void {
    $result = ThreadMessageResponseContentImageUrl::from(threadMessageResource()['content'][2]['image_url']);

    expect($result)
        ->url->toBe('https://example.com/image.png')
        ->detail->toBe('high');
});

test('as array accessible', function (): void {
    $result = ThreadMessageResponseContentImageUrl::from(threadMessageResource()['content'][2]['image_url']);

    expect($result['url'])
        ->toBe('https://example.com/image.png')
        ->and($result['detail'])
        ->toBe('high');
});

test('to array', function (): void {
    $result = ThreadMessageResponseContentImageUrl::from(threadMessageResource()['content'][2]['image_url']);

    expect($result->toArray())
        ->toBe(threadMessageResource()['content'][2]['image_url']);
});
