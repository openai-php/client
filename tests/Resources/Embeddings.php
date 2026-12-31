<?php

use OpenAI\Responses\Embeddings\CreateResponse;
use OpenAI\Responses\Embeddings\CreateResponseEmbedding;
use OpenAI\Responses\Embeddings\CreateResponseUsage;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\ValueObjects\Transporter\Response;

test('create', function () {
    $client = mockClient('POST', 'embeddings', [
        'model' => 'text-similarity-babbage-001',
        'input' => 'The food was delicious and the waiter...',
    ], Response::from(embeddingList(), metaHeaders()));

    $result = $client->embeddings()->create([
        'model' => 'text-similarity-babbage-001',
        'input' => 'The food was delicious and the waiter...',
    ]);

    expect($result)
        ->toBeInstanceOf(CreateResponse::class)
        ->object->toBe('list')
        ->embeddings->toBeArray()->toHaveCount(2)
        ->embeddings->each->toBeInstanceOf(CreateResponseEmbedding::class)
        ->usage->toBeInstanceOf(CreateResponseUsage::class);

    expect($result->embeddings[0])
        ->object->toBe('embedding')
        ->index->toBe(0)
        ->embedding->toBeArray()->toBe([
            -0.008906792,
            -0.013743395,
            0.009874112,
        ]);

    expect($result->usage)
        ->promptTokens->toBe(8)
        ->totalTokens->toBe(8);

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('create with base64 encoding', function () {
    $embeddings = ['AACAPwAAAMA=', 'AAAAPwAAQEA='];
    $payload = embeddingList();
    $payload['data'][0]['embedding'] = $embeddings[0];
    $payload['data'][1]['embedding'] = $embeddings[1];
    $payload['data'][1]['index'] = 1;

    $parameters = [
        'model' => 'text-embedding-3-small',
        'input' => ['one', 'two'],
        'encoding_format' => 'base64',
    ];
    $client = mockClient('POST', 'embeddings', $parameters, Response::from($payload, metaHeaders()));

    $result = $client->embeddings()->create($parameters);

    expect($result->embeddings[0]->embedding)->toBe($embeddings[0])
        ->and($result->embeddings[1]->embedding)->toBe($embeddings[1])
        ->and($result->toArray())->toBe($payload);
});
