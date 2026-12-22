<?php

use GuzzleHttp\Psr7\Response as Psr7Response;
use GuzzleHttp\Psr7\Stream;
use OpenAI\Client;
use OpenAI\Contracts\TransporterContract;
use OpenAI\Exceptions\InvalidArgumentException;
use OpenAI\Responses\Agents\Sessions\AgentSessionDeleteResponse;
use OpenAI\Responses\Agents\Sessions\AgentSessionListResponse;
use OpenAI\Responses\Agents\Sessions\AgentSessionResponse;
use OpenAI\Responses\Agents\Sessions\AgentSessionStreamedResponse;
use OpenAI\Responses\Agents\Sessions\Streaming\Session;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\StreamResponse;
use OpenAI\ValueObjects\ApiKey;
use OpenAI\ValueObjects\Transporter\BaseUri;
use OpenAI\ValueObjects\Transporter\Headers;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\QueryParams;
use OpenAI\ValueObjects\Transporter\Response;

test('create', function (): void {
    $client = mockClient('POST', 'agents/sessions', [
        'environment' => ['type' => 'none'],
        'agent_id' => 'agent_abc123',
        'input' => 'Summarise the latest invoice.',
    ], Response::from(agentSessionResource(), metaHeaders()));

    $result = $client->agents()->sessions()->create([
        'environment' => ['type' => 'none'],
        'agent_id' => 'agent_abc123',
        'input' => 'Summarise the latest invoice.',
    ]);

    expect($result)
        ->toBeInstanceOf(AgentSessionResponse::class)
        ->id->toBe('sess_abc123')
        ->object->toBe('agent.session')
        ->status->toBe('idle');

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('create throws an exception if stream option is true', function (): void {
    OpenAI::client('foo')->agents()->sessions()->create([
        'environment' => ['type' => 'none'],
        'agent_id' => 'agent_abc123',
        'input' => 'Summarise the latest invoice.',
        'stream' => true,
    ]);
})->throws(InvalidArgumentException::class, 'Stream option is not supported. Please use the createStreamed() method instead.');

test('create streamed', function (): void {
    $response = new Psr7Response(
        headers: metaHeaders(),
        body: new Stream(agentSessionStream()),
    );

    $client = mockStreamClient('POST', 'agents/sessions', [
        'environment' => ['type' => 'none'],
        'agent_id' => 'agent_abc123',
        'input' => 'Summarise the latest invoice.',
        'stream' => true,
    ], $response);

    $result = $client->agents()->sessions()->createStreamed([
        'environment' => ['type' => 'none'],
        'agent_id' => 'agent_abc123',
        'input' => 'Summarise the latest invoice.',
    ]);

    expect($result)
        ->toBeInstanceOf(StreamResponse::class)
        ->toBeInstanceOf(IteratorAggregate::class);

    expect($result->getIterator())
        ->toBeInstanceOf(Iterator::class);

    expect($result->getIterator()->current())
        ->toBeInstanceOf(AgentSessionStreamedResponse::class)
        ->event->toBe('agent.session.created')
        ->response->toBeInstanceOf(Session::class)
        ->response->session->id->toBe('sess_abc123');

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('create streamed sends the agents=v1 beta header and always streams', function (): void {
    $transporter = Mockery::mock(TransporterContract::class);

    $transporter
        ->shouldReceive('requestStream')
        ->once()
        ->withArgs(function (Payload $payload): bool {
            $request = $payload->toRequest(BaseUri::from('api.openai.com/v1'), Headers::withAuthorization(ApiKey::from('foo')), QueryParams::create());

            return $request->getHeaderLine('OpenAI-Beta') === 'agents=v1'
                && json_decode((string) $request->getBody(), true)['stream'] === true;
        })
        ->andReturn(new Psr7Response(body: new Stream(agentSessionStream())));

    (new Client($transporter))->agents()->sessions()->createStreamed([
        'environment' => ['type' => 'none'],
        'input' => 'Hello',
        'stream' => false,
    ]);
});

test('list', function (): void {
    $client = mockClient('GET', 'agents/sessions', [
        'agent_id' => 'agent_abc123',
        'limit' => 10,
    ], Response::from(agentSessionListResource(), metaHeaders()));

    $result = $client->agents()->sessions()->list([
        'agent_id' => 'agent_abc123',
        'limit' => 10,
    ]);

    expect($result)
        ->toBeInstanceOf(AgentSessionListResponse::class)
        ->object->toBe('list')
        ->data->toBeArray()->toHaveCount(2)
        ->data->each->toBeInstanceOf(AgentSessionResponse::class)
        ->firstId->toBe('sess_abc123')
        ->lastId->toBe('sess_def456')
        ->hasMore->toBeFalse();

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('retrieve', function (): void {
    $client = mockClient('GET', 'agents/sessions/sess_abc123', [], Response::from(agentSessionResource(), metaHeaders()));

    $result = $client->agents()->sessions()->retrieve('sess_abc123');

    expect($result)
        ->toBeInstanceOf(AgentSessionResponse::class)
        ->id->toBe('sess_abc123');

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('update', function (): void {
    $client = mockClient('POST', 'agents/sessions/sess_abc123', [
        'agent' => ['reasoning' => ['effort' => 'low']],
    ], Response::from(agentSessionResource(), metaHeaders()));

    $result = $client->agents()->sessions()->update('sess_abc123', [
        'agent' => ['reasoning' => ['effort' => 'low']],
    ]);

    expect($result)
        ->toBeInstanceOf(AgentSessionResponse::class)
        ->id->toBe('sess_abc123');

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('delete', function (): void {
    $client = mockClient('DELETE', 'agents/sessions/sess_abc123', [], Response::from(agentSessionDeleteResource(), metaHeaders()));

    $result = $client->agents()->sessions()->delete('sess_abc123');

    expect($result)
        ->toBeInstanceOf(AgentSessionDeleteResponse::class)
        ->id->toBe('sess_abc123')
        ->object->toBe('agent.session.deleted')
        ->deleted->toBeTrue();

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});
