<?php

use OpenAI\Responses\Files\ListResponse;
use OpenAI\Responses\Files\RetrieveResponse;
use OpenAI\Responses\Meta\MetaInformation;

test('from', function (): void {
    $response = ListResponse::from(fileListResource(), meta());

    expect($response)
        ->toBeInstanceOf(ListResponse::class)
        ->object->toBe('list')
        ->data->toBeArray()->toHaveCount(2)
        ->data->each->toBeInstanceOf(RetrieveResponse::class)
        ->firstId->toBe('file-XjGxS3KTG0uNmNOK362iJua3')
        ->lastId->toBe('file-XjGxS3KTG0uNmNOK362iJua3')
        ->hasMore->toBeFalse()
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('as array accessible', function (): void {
    $response = ListResponse::from(fileListResource(), meta());

    expect($response['object'])->toBe('list');
});

test('to array', function (): void {
    $response = ListResponse::from(fileListResource(), meta());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(fileListResource());
});

test('fake', function (): void {
    $response = ListResponse::fake();

    expect($response['data'][0])
        ->id->toBe('file-XjGxS3KTG0uNmNOK362iJua3');
});

test('fake with override', function (): void {
    $response = ListResponse::fake([
        'data' => [
            [
                'id' => 'file-1234',
            ],
        ],
    ]);

    expect($response['data'][0])
        ->id->toBe('file-1234');
});
