<?php

use OpenAI\Client;
use OpenAI\Contracts\TransporterContract;
use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreDeleteResponse;
use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreListResponse;
use OpenAI\Responses\Agents\HistoryStores\AgentHistoryStoreResponse;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\ValueObjects\ApiKey;
use OpenAI\ValueObjects\Transporter\BaseUri;
use OpenAI\ValueObjects\Transporter\Headers;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\QueryParams;
use OpenAI\ValueObjects\Transporter\Response;

test('create', function () {
    $client = mockClient('POST', 'agents/history_stores', [
        'name' => 'Support history',
        'metadata' => ['team' => 'support'],
    ], Response::from(agentHistoryStoreResource(), metaHeaders()));

    $result = $client->agents()->historyStores()->create([
        'name' => 'Support history',
        'metadata' => ['team' => 'support'],
    ]);

    expect($result)
        ->toBeInstanceOf(AgentHistoryStoreResponse::class)
        ->id->toBe('histstore_abc123')
        ->createdAt->toBe(1760000000)
        ->metadata->toBe(['team' => 'support'])
        ->name->toBe('Support history');

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('list', function () {
    $client = mockClient('GET', 'agents/history_stores', [
        'limit' => 10,
    ], Response::from(agentHistoryStoreListResource(), metaHeaders()));

    $result = $client->agents()->historyStores()->list([
        'limit' => 10,
    ]);

    expect($result)
        ->toBeInstanceOf(AgentHistoryStoreListResponse::class)
        ->object->toBe('page')
        ->data->toBeArray()->toHaveCount(2)
        ->data->each->toBeInstanceOf(AgentHistoryStoreResponse::class)
        ->hasMore->toBeFalse()
        ->next->toBeNull();

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('retrieve', function () {
    $client = mockClient('GET', 'agents/history_stores/histstore_abc123', [], Response::from(agentHistoryStoreResource(), metaHeaders()));

    $result = $client->agents()->historyStores()->retrieve('histstore_abc123');

    expect($result)
        ->toBeInstanceOf(AgentHistoryStoreResponse::class)
        ->id->toBe('histstore_abc123');

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('update', function () {
    $client = mockClient('POST', 'agents/history_stores/histstore_abc123', [
        'name' => 'Support history',
    ], Response::from(agentHistoryStoreResource(), metaHeaders()));

    $result = $client->agents()->historyStores()->update('histstore_abc123', [
        'name' => 'Support history',
    ]);

    expect($result)
        ->toBeInstanceOf(AgentHistoryStoreResponse::class)
        ->name->toBe('Support history');

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('delete', function () {
    $client = mockClient('DELETE', 'agents/history_stores/histstore_abc123', [], Response::from(agentHistoryStoreDeleteResource(), metaHeaders()));

    $result = $client->agents()->historyStores()->delete('histstore_abc123');

    expect($result)
        ->toBeInstanceOf(AgentHistoryStoreDeleteResponse::class)
        ->id->toBe('histstore_abc123')
        ->deleted->toBeTrue();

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
        ->andReturn(Response::from(agentHistoryStoreListResource(), metaHeaders()));

    (new Client($transporter, nullDispatcher()))->agents()->historyStores()->list();
});
