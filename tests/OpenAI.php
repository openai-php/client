<?php

use GuzzleHttp\Client as GuzzleClient;
use OpenAI\Client;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

it('may create a client', function () {
    $openAI = OpenAI::client('foo');

    expect($openAI)->toBeInstanceOf(Client::class);
});

it('sets organization when provided', function () {
    $openAI = OpenAI::client('foo', 'nunomaduro');

    expect($openAI)->toBeInstanceOf(Client::class);
});

it('sets project when provided', function () {
    $openAI = OpenAI::client('foo', 'nunomaduro', 'openai_proj');

    expect($openAI)->toBeInstanceOf(Client::class);
});

it('may create a client via factory', function () {
    $openAI = OpenAI::factory()
        ->withApiKey('foo')
        ->make();

    expect($openAI)->toBeInstanceOf(Client::class);
});

it('sets an organization via factory', function () {
    $openAI = OpenAI::factory()
        ->withOrganization('nunomaduro')
        ->make();

    expect($openAI)->toBeInstanceOf(Client::class);
});

it('sets an project via factory', function () {
    $openAI = OpenAI::factory()
        ->withOrganization('nunomaduro')
        ->withProject('openai_proj')
        ->make();

    expect($openAI)->toBeInstanceOf(Client::class);
});

it('sets a custom client via factory', function () {
    $openAI = OpenAI::factory()
        ->withHttpClient(new GuzzleClient)
        ->make();

    expect($openAI)->toBeInstanceOf(Client::class);
});

it('sets a custom base url via factory', function () {
    $openAI = OpenAI::factory()
        ->withBaseUri('https://openai.example.com/v1')
        ->make();

    expect($openAI)->toBeInstanceOf(Client::class);
});

it('sets a custom header via factory', function () {
    $openAI = OpenAI::factory()
        ->withHttpHeader('X-My-Header', 'foo')
        ->make();

    expect($openAI)->toBeInstanceOf(Client::class);
});

it('sets a custom query parameter via factory', function () {
    $openAI = OpenAI::factory()
        ->withQueryParam('my-param', 'bar')
        ->make();

    expect($openAI)->toBeInstanceOf(Client::class);
});

it('sets a custom event dispatcher via factory', function () {
    $dispatcher = recordingDispatcher();

    $openAI = OpenAI::factory()
        ->withEventDispatcher($dispatcher)
        ->make();

    expect($openAI)->toBeInstanceOf(Client::class);

    $openAI->chat()->event((object) ['foo' => 'bar']);

    expect($dispatcher->events)->toHaveCount(1)
        ->and($dispatcher->events[0])->foo->toBe('bar');
});

it('sets a callable as event dispatcher via factory', function () {
    $events = [];

    $openAI = OpenAI::factory()
        ->withEventDispatcher(function (object $event) use (&$events): void {
            $events[] = $event;
        })
        ->make();

    $openAI->chat()->event((object) ['foo' => 'bar']);

    expect($events)->toHaveCount(1)
        ->and($events[0])->foo->toBe('bar');
});

it('sets a dispatcher that is not PSR-14 as event dispatcher via factory', function () {
    // The shape of the Laravel event dispatcher, whose dispatch method returns the results of the listeners.
    $dispatcher = new class
    {
        /** @var array<int, object> */
        public array $events = [];

        public function dispatch(object|string $event, mixed $payload = [], bool $halt = false): ?array
        {
            $this->events[] = $event;

            return null;
        }
    };

    $openAI = OpenAI::factory()
        ->withEventDispatcher($dispatcher->dispatch(...))
        ->make();

    $openAI->chat()->event($event = new stdClass);

    expect($dispatcher->events)->toBe([$event]);
});

it('does not require an event dispatcher', function () {
    $openAI = OpenAI::factory()->make();

    $openAI->chat()->event((object) ['foo' => 'bar']);

    expect($openAI)->toBeInstanceOf(Client::class);
});

it('sets a custom stream handler via factory', function () {
    $openAI = OpenAI::factory()
        ->withHttpClient($client = new GuzzleClient)
        ->withStreamHandler(fn (RequestInterface $request): ResponseInterface => $client->send($request, ['stream' => true]))
        ->make();

    expect($openAI)->toBeInstanceOf(Client::class);
});
