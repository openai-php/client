<?php

use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\Models\RetrieveResponse;

test('from', function (): void {
    $result = RetrieveResponse::from(model(), meta());

    expect($result)
        ->toBeInstanceOf(RetrieveResponse::class)
        ->id->toBe('text-babbage:001')
        ->object->toBe('model')
        ->created->toBe(1642018370)
        ->ownedBy->toBe('openai')
        ->shutdownDate->toBeNull()
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('from deprecated', function (): void {
    $result = RetrieveResponse::from(deprecatedModel(), meta());

    expect($result)
        ->id->toBe('gpt-4o-2024-08-06')
        ->shutdownDate->toBe('2027-01-14');

    expect($result->toArray())
        ->toBe(deprecatedModel());
});

test('from google', function (): void {
    $result = RetrieveResponse::from(googleModel(), meta());

    expect($result)
        ->toBeInstanceOf(RetrieveResponse::class)
        ->id->toBe('text-davinci-003')
        ->object->toBe('model')
        ->ownedBy->toBe('google')
        ->shutdownDate->toBeNull()
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('from azure', function (): void {
    $result = RetrieveResponse::from(azureModel(), meta());

    expect($result)
        ->toBeInstanceOf(RetrieveResponse::class)
        ->id->toBe('gpt-35-turbo')
        ->object->toBe('model')
        ->created->toBe(1700000000)
        ->ownedBy->toBeNull()
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('as array accessible', function (): void {
    $result = RetrieveResponse::from(model(), meta());

    expect($result['id'])->toBe('text-babbage:001');
});

test('to array', function (): void {
    $result = RetrieveResponse::from(model(), meta());

    expect($result->toArray())
        ->toBe(model());
});

test('fake', function (): void {
    $response = RetrieveResponse::fake();

    expect($response)
        ->id->toBe('text-babbage:001')
        ->ownedBy->toBe('openai');
});

test('fake with override', function (): void {
    $response = RetrieveResponse::fake([
        'id' => 'text-1234',
        'owned_by' => 'xyz-dev',
    ]);

    expect($response)
        ->id->toBe('text-1234')
        ->ownedBy->toBe('xyz-dev');
});
