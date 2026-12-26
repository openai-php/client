<?php

use OpenAI\Responses\Embeddings\CreateResponseEmbedding;

test('from', function () {
    $result = CreateResponseEmbedding::from(embedding());

    expect($result)
        ->object->toBe('embedding')
        ->index->toBe(0)
        ->embedding->toBeArray()->toBe([
            -0.008906792,
            -0.013743395,
            0.009874112,
        ]);
});

test('from without index', function () {
    $result = CreateResponseEmbedding::from(embeddingWithoutIndex());

    expect($result)
        ->object->toBe('embedding')
        ->index->toBeNull()
        ->embedding->toBeArray()->toBe([
            -0.008906792,
            -0.013743395,
            0.009874112,
        ]);
});

test('to array', function () {
    $result = CreateResponseEmbedding::from(embedding());

    expect($result->toArray())
        ->toBe(embedding());
});

test('preserves an explicitly base64-encoded embedding', function () {
    $data = ['object' => 'embedding', 'index' => 0, 'embedding' => 'AACAPwAAAMA='];

    $result = CreateResponseEmbedding::from($data);

    expect($result->embedding)->toBe($data['embedding'])
        ->and($result->index)->toBe(0)
        ->and($result->toArray())->toBe($data);
});
