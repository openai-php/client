<?php

use OpenAI\Client;
use OpenAI\Contracts\TransporterContract;
use OpenAI\Responses\Agents\MemoryStores\AgentMemoryStoreListResponse;
use OpenAI\Responses\Agents\MemoryStores\AgentMemoryStoreResponse;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\ValueObjects\ApiKey;
use OpenAI\ValueObjects\Transporter\BaseUri;
use OpenAI\ValueObjects\Transporter\Headers;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\QueryParams;
use OpenAI\ValueObjects\Transporter\Response;

test('create', function () {
    $client = mockClient('POST', 'agents/memory_stores', [
        'name' => 'Support memory',
        'metadata' => ['team' => 'support'],
    ], Response::from(agentMemoryStoreResource(), metaHeaders()));

    $result = $client->agents()->memoryStores()->create([
        'name' => 'Support memory',
        'metadata' => ['team' => 'support'],
    ]);

    expect($result)
        ->toBeInstanceOf(AgentMemoryStoreResponse::class)
        ->id->toBe('memstore_abc123')
        ->createdAt->toBe(1760000000)
        ->metadata->toBe(['team' => 'support'])
        ->name->toBe('Support memory');

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('list', function () {
    $client = mockClient('GET', 'agents/memory_stores', [
        'limit' => 10,
    ], Response::from(agentMemoryStoreListResource(), metaHeaders()));

    $result = $client->agents()->memoryStores()->list([
        'limit' => 10,
    ]);

    expect($result)
        ->toBeInstanceOf(AgentMemoryStoreListResponse::class)
        ->object->toBe('page')
        ->data->toBeArray()->toHaveCount(2)
        ->data->each->toBeInstanceOf(AgentMemoryStoreResponse::class)
        ->hasMore->toBeFalse()
        ->next->toBeNull();

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('retrieve', function () {
    $client = mockClient('GET', 'agents/memory_stores/memstore_abc123', [], Response::from(agentMemoryStoreResource(), metaHeaders()));

    $result = $client->agents()->memoryStores()->retrieve('memstore_abc123');

    expect($result)
        ->toBeInstanceOf(AgentMemoryStoreResponse::class)
        ->id->toBe('memstore_abc123');

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('update', function () {
    $client = mockClient('POST', 'agents/memory_stores/memstore_abc123', [
        'name' => 'Support memory',
    ], Response::from(agentMemoryStoreResource(), metaHeaders()));

    $result = $client->agents()->memoryStores()->update('memstore_abc123', [
        'name' => 'Support memory',
    ]);

    expect($result)
        ->toBeInstanceOf(AgentMemoryStoreResponse::class)
        ->name->toBe('Support memory');

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('sends the agents=v1 beta header with the request', function () {
    $transporter = Mockery::mock(TransporterContract::class);

    $transporter
        ->shouldReceive('requestObject')
        ->once()
        ->withArgs(function (Payload $payload): bool {
            $request = $payload->toRequest(BaseUri::from('api.openai.com/v1'), Headers::withAuthorization(ApiKey::from('foo')), QueryParams::create());

            return $request->getHeaderLine('OpenAI-Beta') === 'agents=v1';
        })
        ->andReturn(Response::from(agentMemoryStoreListResource(), metaHeaders()));

    (new Client($transporter, nullDispatcher()))->agents()->memoryStores()->list();
});
