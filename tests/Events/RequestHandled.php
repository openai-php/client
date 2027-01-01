<?php

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use OpenAI\Client;
use OpenAI\Contracts\TransporterContract;
use OpenAI\Enums\Transporter\ContentType;
use OpenAI\Enums\Transporter\Method;
use OpenAI\Events\Dispatcher;
use OpenAI\Events\RequestHandled;
use OpenAI\Exceptions\ErrorException;
use OpenAI\Exceptions\InvalidArgumentException;
use OpenAI\Exceptions\RateLimitException;
use OpenAI\Exceptions\ServerException;
use OpenAI\Exceptions\TransporterException;
use OpenAI\Exceptions\UnserializableResponse;
use OpenAI\Responses\Audio\TranscriptionResponse;
use OpenAI\Responses\Chat\CreateResponse;
use OpenAI\Responses\Chat\CreateStreamedResponse;
use OpenAI\Responses\Live\Sessions\CreateResponse as LiveSessionResponse;
use OpenAI\Responses\Models\ListResponse;
use OpenAI\Responses\Realtime\ClientSecretResponse;
use OpenAI\Responses\StreamResponse;
use OpenAI\Responses\Uploads\Parts\UploadPartResponse;
use OpenAI\Responses\VectorStores\Search\VectorStoreSearchResponse;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\Response as TransporterResponse;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Message\RequestInterface;

/**
 * Creates a real client that answers with the given HTTP responses and reports to the given event dispatcher.
 *
 * @param  array<int, Response|Throwable>  $responses
 */
function eventClient(EventDispatcherInterface $dispatcher, array $responses): Client
{
    $http = new GuzzleClient(['handler' => HandlerStack::create(new MockHandler($responses))]);

    return OpenAI::factory()
        ->withApiKey('foo')
        ->withHttpClient($http)
        ->withEventDispatcher($dispatcher)
        ->make();
}

function jsonHttpResponse(array $data, int $status = 200): Response
{
    return new Response($status, ['Content-Type' => 'application/json'], json_encode($data, JSON_THROW_ON_ERROR));
}

it('holds the payload and the response', function () {
    $payload = Payload::list('models');
    $response = ListResponse::from(modelList(), meta());

    $event = new RequestHandled($payload, $response);

    expect($event)
        ->payload->toBe($payload)
        ->response->toBe($response);
});

it('is dispatched with the response the caller receives', function () {
    $dispatcher = recordingDispatcher();
    $client = eventClient($dispatcher, [jsonHttpResponse(chatCompletion())]);

    $result = $client->chat()->create([
        'model' => 'gpt-4o',
        'messages' => [['role' => 'user', 'content' => 'Hello!']],
    ]);

    expect($dispatcher->events)->toHaveCount(1)
        ->and($dispatcher->events[0])->toBeInstanceOf(RequestHandled::class)
        ->and($dispatcher->events[0]->response)
        ->toBeInstanceOf(CreateResponse::class)
        ->toBe($result);
});

it('exposes what has been sent to the API', function () {
    $dispatcher = recordingDispatcher();
    $client = eventClient($dispatcher, [jsonHttpResponse(chatCompletion())]);

    $client->chat()->create([
        'model' => 'gpt-4o',
        'messages' => [['role' => 'user', 'content' => 'Hello!']],
    ]);

    expect($dispatcher->events[0]->payload)
        ->toBeInstanceOf(Payload::class)
        ->method->toBe(Method::POST)
        ->contentType->toBe(ContentType::JSON)
        ->parameters->toBe([
            'model' => 'gpt-4o',
            'messages' => [['role' => 'user', 'content' => 'Hello!']],
        ])
        ->and($dispatcher->events[0]->payload->uri->toString())->toBe('chat/completions');
});

it('exposes the usage of the response', function () {
    $dispatcher = recordingDispatcher();
    $client = eventClient($dispatcher, [jsonHttpResponse(chatCompletion())]);

    $client->chat()->create(['model' => 'gpt-4o', 'messages' => []]);

    expect($dispatcher->events[0]->response->usage->totalTokens)
        ->toBe(chatCompletion()['usage']['total_tokens']);
});

it('exposes the headers of the request', function () {
    $dispatcher = recordingDispatcher();
    $client = eventClient($dispatcher, [new Response(200, [], '')]);

    $client->agents()->sessions()->events()->create('sess_abc123', ['events' => []]);

    expect($dispatcher->events[0]->payload->headers)->toBe(['OpenAI-Beta' => 'agents=v1']);
});

it('is dispatched once per request, in order', function () {
    $dispatcher = recordingDispatcher();
    $client = eventClient($dispatcher, [
        jsonHttpResponse(modelList()),
        jsonHttpResponse(model()),
    ]);

    $client->models()->list();
    $client->models()->retrieve('da-vinci');

    expect($dispatcher->events)->toHaveCount(2)
        ->and($dispatcher->events[0]->payload->uri->toString())->toBe('models')
        ->and($dispatcher->events[1]->payload->uri->toString())->toBe('models/da-vinci');
});

it('is dispatched with the content of content requests', function () {
    $dispatcher = recordingDispatcher();
    $client = eventClient($dispatcher, [new Response(200, ['Content-Type' => 'application/jsonl'], fileContentResource())]);

    $result = $client->files()->download('file-XjGxS3KTG0uNmNOK362iJua3');

    expect($dispatcher->events)->toHaveCount(1)
        ->and($dispatcher->events[0]->response)->toBe($result)->toBe(fileContentResource())
        ->and($dispatcher->events[0]->payload->method)->toBe(Method::GET);
});

it('is dispatched with an empty string for requests without a response', function () {
    $dispatcher = recordingDispatcher();
    $client = eventClient($dispatcher, [new Response(200, [], '')]);

    $client->live()->sessions()->hangup('sess_abc123');

    expect($dispatcher->events)->toHaveCount(1)
        ->and($dispatcher->events[0]->response)->toBe('')
        ->and($dispatcher->events[0]->payload->uri->toString())->toBe('live/sessions/sess_abc123/hangup');
});

it('is dispatched for responses that are either text or json', function () {
    $dispatcher = recordingDispatcher();
    $client = eventClient($dispatcher, [new Response(200, ['Content-Type' => 'text/plain; charset=utf-8'], audioTranscriptionText())]);

    $result = $client->audio()->transcribe([
        'file' => audioFileResource(),
        'model' => 'whisper-1',
        'response_format' => 'text',
    ]);

    expect($dispatcher->events)->toHaveCount(1)
        ->and($dispatcher->events[0]->response)
        ->toBeInstanceOf(TranscriptionResponse::class)
        ->toBe($result)
        ->and($dispatcher->events[0]->payload->contentType)->toBe(ContentType::MULTIPART);
});

it('is not dispatched for streamed requests', function () {
    $dispatcher = recordingDispatcher();

    $client = OpenAI::factory()
        ->withHttpClient(new GuzzleClient)
        ->withStreamHandler(fn (RequestInterface $request): Response => new Response(200, ['Content-Type' => 'text/event-stream'], chatCompletionStream()))
        ->withEventDispatcher($dispatcher)
        ->make();

    $stream = $client->chat()->createStreamed([
        'model' => 'gpt-4o',
        'messages' => [['role' => 'user', 'content' => 'Hello!']],
    ]);

    expect($stream)->toBeInstanceOf(StreamResponse::class)
        ->and(iterator_to_array($stream))->not->toBeEmpty()->each->toBeInstanceOf(CreateStreamedResponse::class)
        ->and($dispatcher->events)->toHaveCount(1)
        ->and($dispatcher->events[0])->not->toBeInstanceOf(RequestHandled::class);
});

it('is dispatched by nested resources', function () {
    $dispatcher = recordingDispatcher();
    $client = eventClient($dispatcher, [jsonHttpResponse(chatCompletionMessages())]);

    $client->chat()->messages()->list('chatcmpl-abc123');

    expect($dispatcher->events)->toHaveCount(1)
        ->and($dispatcher->events[0])->toBeInstanceOf(RequestHandled::class)
        ->and($dispatcher->events[0]->payload->uri->toString())->toBe('chat/completions/chatcmpl-abc123/messages');
});

it('is dispatched by clients with scoped http headers', function () {
    $dispatcher = recordingDispatcher();
    $client = eventClient($dispatcher, [jsonHttpResponse(modelList()), jsonHttpResponse(modelList())]);

    $client->withHttpHeaders(['X-Request-Id' => 'first'])->models()->list();
    $client->models()->list();

    expect($dispatcher->events)->toHaveCount(2)
        ->each->toBeInstanceOf(RequestHandled::class);
});

it('is not dispatched when the API returns an error', function (Response $response, string $exception) {
    $dispatcher = recordingDispatcher();
    $client = eventClient($dispatcher, [$response]);

    expect(fn (): ListResponse => $client->models()->list())->toThrow($exception)
        ->and($dispatcher->events)->toBeEmpty();
})->with([
    'an error payload' => [
        fn (): Response => jsonHttpResponse(['error' => ['message' => 'Incorrect API key provided.', 'type' => 'invalid_request_error', 'param' => null, 'code' => 'invalid_api_key']], 401),
        ErrorException::class,
    ],
    'a rate limit' => [fn (): Response => new Response(429), RateLimitException::class],
    'a server error' => [fn (): Response => new Response(500), ServerException::class],
    'an unserializable body' => [
        fn (): Response => new Response(200, ['Content-Type' => 'application/json'], '{not json'),
        UnserializableResponse::class,
    ],
]);

it('is not dispatched when the request can not be sent', function () {
    $dispatcher = recordingDispatcher();

    $transporter = Mockery::mock(TransporterContract::class);
    $transporter->shouldReceive('requestObject')->once()->andThrow(
        new TransporterException(new ConnectException('Could not resolve host.', new Request('GET', 'models')))
    );

    $client = new Client($transporter, new Dispatcher($dispatcher));

    expect(fn (): ListResponse => $client->models()->list())->toThrow(TransporterException::class)
        ->and($dispatcher->events)->toBeEmpty();
});

it('is not dispatched when the request is refused before it is sent', function () {
    $dispatcher = recordingDispatcher();
    $client = eventClient($dispatcher, []);

    expect(fn (): CreateResponse => $client->chat()->create(['model' => 'gpt-4o', 'messages' => [], 'stream' => true]))
        ->toThrow(InvalidArgumentException::class)
        ->and($dispatcher->events)->toBeEmpty();
});

it('lets exceptions of the listeners bubble up', function () {
    $dispatcher = Mockery::mock(EventDispatcherInterface::class);
    $dispatcher->shouldReceive('dispatch')->once()->andThrow(new RuntimeException('Listener failed.'));

    eventClient($dispatcher, [jsonHttpResponse(modelList())])->models()->list();
})->throws(RuntimeException::class, 'Listener failed.');

/*
 * The endpoints below are not exercised through `mockClient()` anywhere else, which is the helper that
 * asserts that exactly one "request handled" event is dispatched, or one "stream opened" event for a streamed request. They are
 * covered here instead, so that every endpoint of the client is known to behave that way.
 */

it('is replaced by a stream opened event on the streamed endpoints of threads and runs', function (string $resource, Closure $call) {
    $response = new Response(headers: metaHeaders(), body: runCreatedThreadRunStream());

    $client = mockStreamClient('POST', $resource, [], $response, validateParams: false);

    expect($call($client))->toBeInstanceOf(StreamResponse::class);
})->with([
    'threads create and run' => [
        'threads/runs',
        fn (Client $client): StreamResponse => $client->threads()->createAndRunStreamed(['assistant_id' => 'asst_gxzBkD1wkKEloYqZ410pT5pd']),
    ],
    'runs create' => [
        'threads/thread_agvtHUGezjTCt4SKgQg0NJ2Y/runs',
        fn (Client $client): StreamResponse => $client->threads()->runs()->createStreamed('thread_agvtHUGezjTCt4SKgQg0NJ2Y', ['assistant_id' => 'asst_gxzBkD1wkKEloYqZ410pT5pd']),
    ],
    'runs submit tool outputs' => [
        'threads/thread_agvtHUGezjTCt4SKgQg0NJ2Y/runs/run_4RCYyYzX9m41WQicoJtUQAb8/submit_tool_outputs',
        fn (Client $client): StreamResponse => $client->threads()->runs()->submitToolOutputsStreamed('thread_agvtHUGezjTCt4SKgQg0NJ2Y', 'run_4RCYyYzX9m41WQicoJtUQAb8', ['tool_outputs' => []]),
    ],
]);

it('is dispatched by vector store searches', function () {
    $client = mockClient('POST', 'vector_stores/vs_asst_M5oJAoyLEILhEWhmuKbbY3Ej/search', ['query' => 'What is the return policy?'], TransporterResponse::from(vectorStoreSearchResource(), metaHeaders()));

    $result = $client->vectorStores()->search('vs_asst_M5oJAoyLEILhEWhmuKbbY3Ej', ['query' => 'What is the return policy?']);

    expect($result)->toBeInstanceOf(VectorStoreSearchResponse::class);
});

it('is dispatched by upload parts', function () {
    $client = mockClient('POST', 'uploads/upload_abc123/parts', [], TransporterResponse::from(uploadPartResource(), metaHeaders()), validateParams: false);

    $result = $client->uploads()->parts()->create('upload_abc123', ['data' => 'hello']);

    expect($result)->toBeInstanceOf(UploadPartResponse::class);
});

it('is dispatched by realtime client secrets', function () {
    $client = mockClient('POST', 'realtime/client_secrets', [], TransporterResponse::from(ClientSecretResponse::fake()->toArray(), metaHeaders()));

    $result = $client->realtime()->createClientSecret();

    expect($result)->toBeInstanceOf(ClientSecretResponse::class);
});

it('is dispatched by live sessions', function () {
    $parameters = ['session' => ['model' => 'gpt-live-1.1'], 'transport' => ['type' => 'sip']];

    $client = mockClient('POST', 'live/sessions', $parameters, TransporterResponse::from(LiveSessionResponse::fake()->toArray(), metaHeaders()));

    expect($client->live()->sessions()->create($parameters))->toBeInstanceOf(LiveSessionResponse::class);

    $client = mockContentClient('POST', 'live/sessions/sess_abc123/hangup', [], '', validateParams: false);

    $client->live()->sessions()->hangup('sess_abc123');
});
