<?php

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Psr7\Response;
use OpenAI\Client;
use OpenAI\Events\RequestHandled;
use OpenAI\Events\StreamOpened;
use OpenAI\Exceptions\ErrorException;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\StreamResponse;
use OpenAI\ValueObjects\Transporter\Payload;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Message\RequestInterface;

function streamEventClient(EventDispatcherInterface $dispatcher, Response|Throwable $response): Client
{
    return OpenAI::factory()
        ->withApiKey('foo')
        ->withHttpClient(new GuzzleClient)
        ->withStreamHandler(fn (RequestInterface $request): Response => $response instanceof Throwable ? throw $response : $response)
        ->withEventDispatcher($dispatcher)
        ->make();
}

it('holds the payload and the meta information', function () {
    $payload = Payload::create('chat/completions', ['stream' => true]);
    $meta = meta();

    $event = new StreamOpened($payload, $meta);

    expect($event)
        ->payload->toBe($payload)
        ->meta->toBe($meta);
});

it('is dispatched once when a stream is opened, before it is read', function () {
    $dispatcher = recordingDispatcher();
    $client = streamEventClient($dispatcher, new Response(200, metaHeaders(), chatCompletionStream()));

    $stream = $client->chat()->createStreamed([
        'model' => 'gpt-4o',
        'messages' => [['role' => 'user', 'content' => 'Hello!']],
    ]);

    expect($dispatcher->events)->toHaveCount(1)
        ->and($dispatcher->events[0])->toBeInstanceOf(StreamOpened::class)
        ->and($dispatcher->events[0]->payload->uri->toString())->toBe('chat/completions')
        ->and($dispatcher->events[0]->payload->parameters['stream'])->toBeTrue()
        ->and($dispatcher->events[0]->meta)->toBeInstanceOf(MetaInformation::class)
        ->and($dispatcher->events[0]->meta->requestId)->toBe($stream->meta()->requestId);

    expect(iterator_to_array($stream))->not->toBeEmpty()
        ->and($dispatcher->events)->toHaveCount(1);
});

it('does not give the stream to the listener', function () {
    expect(array_keys(get_class_vars(StreamOpened::class)))->toBe(['payload', 'meta']);
});

it('is dispatched for streams of raw content', function () {
    $dispatcher = recordingDispatcher();
    $client = streamEventClient($dispatcher, new Response(200, metaHeaders(), 'audio'));

    $stream = $client->audio()->speechStreamed(['model' => 'tts-1', 'input' => 'Hello!', 'voice' => 'alloy']);

    expect($dispatcher->events)->toHaveCount(1)
        ->and($dispatcher->events[0])->toBeInstanceOf(StreamOpened::class)
        ->and(iterator_to_array($stream))->toBe(['audio'])
        ->and($dispatcher->events)->toHaveCount(1);
});

it('is not dispatched when the stream can not be opened', function () {
    $dispatcher = recordingDispatcher();
    $client = streamEventClient($dispatcher, new Response(401, ['Content-Type' => 'application/json'], json_encode([
        'error' => ['message' => 'Incorrect API key provided.', 'type' => 'invalid_request_error', 'param' => null, 'code' => 'invalid_api_key'],
    ])));

    expect(fn (): StreamResponse => $client->chat()->createStreamed(['model' => 'gpt-4o', 'messages' => []]))
        ->toThrow(ErrorException::class)
        ->and($dispatcher->events)->toBeEmpty();
});

it('is not dispatched for requests that are not streamed', function () {
    $dispatcher = recordingDispatcher();
    $client = eventClient($dispatcher, [jsonHttpResponse(modelList())]);

    $client->models()->list();

    expect($dispatcher->events)->toHaveCount(1)
        ->and($dispatcher->events[0])->toBeInstanceOf(RequestHandled::class);
});
