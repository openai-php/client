<?php

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Stream;
use OpenAI\Client;
use OpenAI\Contracts\TransporterContract;
use OpenAI\Responses\Agents\Sessions\AgentSessionStreamedResponse;
use OpenAI\Responses\Agents\Sessions\Streaming\Session;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\StreamResponse;
use OpenAI\ValueObjects\ApiKey;
use OpenAI\ValueObjects\Transporter\BaseUri;
use OpenAI\ValueObjects\Transporter\Headers;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\QueryParams;

test('create', function (): void {
    $client = mockContentClient('POST', 'agents/sessions/sess_abc123/events', [
        'events' => [[
            'type' => 'agent.session.input.message',
            'input' => [[
                'role' => 'user',
                'content' => [['type' => 'input_text', 'text' => 'Summarise the latest invoice.']],
            ]],
        ]],
    ], '');

    $result = $client->agents()->sessions()->events()->create('sess_abc123', [
        'events' => [[
            'type' => 'agent.session.input.message',
            'input' => [[
                'role' => 'user',
                'content' => [['type' => 'input_text', 'text' => 'Summarise the latest invoice.']],
            ]],
        ]],
    ]);

    expect($result)->toBeNull();
});

test('stream', function (): void {
    $response = new Response(
        headers: metaHeaders(),
        body: new Stream(agentSessionStream()),
    );

    $client = mockStreamClient('GET', 'agents/sessions/sess_abc123/events', [], $response);

    $result = $client->agents()->sessions()->events()->stream('sess_abc123');

    expect($result)
        ->toBeInstanceOf(StreamResponse::class)
        ->toBeInstanceOf(IteratorAggregate::class);

    expect($result->getIterator()->current())
        ->toBeInstanceOf(AgentSessionStreamedResponse::class)
        ->event->toBe('agent.session.created')
        ->response->toBeInstanceOf(Session::class)
        ->response->session->id->toBe('sess_abc123');

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('stream passes its query parameters', function (): void {
    $response = new Response(
        headers: ['Content-Type' => 'text/event-stream'],
        body: new Stream(agentSessionStream()),
    );

    $client = mockStreamClient('GET', 'agents/sessions/sess_abc123/events', ['include_obfuscation' => 'false'], $response);

    $result = $client->agents()->sessions()->events()->stream('sess_abc123', ['include_obfuscation' => 'false']);

    expect($result)->toBeInstanceOf(StreamResponse::class);
});

test('stream sends the agents=v1 beta header', function (): void {
    $transporter = Mockery::mock(TransporterContract::class);

    $transporter
        ->shouldReceive('requestStream')
        ->once()
        ->withArgs(function (Payload $payload): bool {
            $request = $payload->toRequest(BaseUri::from('api.openai.com/v1'), Headers::withAuthorization(ApiKey::from('foo')), QueryParams::create());

            return $request->getHeaderLine('OpenAI-Beta') === 'agents=v1'
                && $request->getMethod() === 'GET';
        })
        ->andReturn(new Response(body: new Stream(agentSessionStream())));

    (new Client($transporter))->agents()->sessions()->events()->stream('sess_abc123');
});

test('stream sends a boolean query parameter as true or false', function (bool $value, string $sent): void {
    $response = new Response(
        headers: ['Content-Type' => 'text/event-stream'],
        body: new Stream(agentSessionStream()),
    );

    $client = mockStreamClient('GET', 'agents/sessions/sess_abc123/events', ['include_obfuscation' => $sent], $response);

    expect($client->agents()->sessions()->events()->stream('sess_abc123', ['include_obfuscation' => $value]))
        ->toBeInstanceOf(StreamResponse::class);
})->with([
    'true' => [true, 'true'],
    'false' => [false, 'false'],
]);
