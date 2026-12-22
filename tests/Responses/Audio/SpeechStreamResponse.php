<?php

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Stream;
use OpenAI\Responses\Audio\SpeechStreamResponse;
use OpenAI\Responses\Meta\MetaInformation;

test('from response', function (): void {
    $response = new Response(
        headers: metaHeaders(),
        body: new Stream(speechStream()),
    );

    $speech = new SpeechStreamResponse($response);

    expect($speech)
        ->toBeInstanceOf(SpeechStreamResponse::class)
        ->getIterator()->toBeInstanceOf(Iterator::class)
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('fake', function (): void {
    $response = SpeechStreamResponse::fake();

    foreach ($response as $chunk) {
        expect($chunk)->toBeString();
    }
});

test('fake with override', function (): void {
    $response = SpeechStreamResponse::fake('fake audio');

    foreach ($response as $chunk) {
        expect($chunk)->toBe('fake audio');
    }
});
