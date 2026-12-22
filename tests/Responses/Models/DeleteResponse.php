<?php

use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\Models\DeleteResponse;

test('from', function (): void {
    $result = DeleteResponse::from(fineTunedModelDeleteResource(), meta());

    expect($result)
        ->id->toBe('curie:ft-acmeco-2021-03-03-21-44-20')
        ->object->toBe('model')
        ->deleted->toBe(true)
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('as array accessible', function (): void {
    $result = DeleteResponse::from(fineTunedModelDeleteResource(), meta());

    expect($result['id'])->toBe('curie:ft-acmeco-2021-03-03-21-44-20');
});

test('to array', function (): void {
    $result = DeleteResponse::from(fineTunedModelDeleteResource(), meta());

    expect($result->toArray())
        ->toBe(fineTunedModelDeleteResource());
});

test('fake', function (): void {
    $response = DeleteResponse::fake();

    expect($response)
        ->id->toBe('curie:ft-acmeco-2021-03-03-21-44-20');
});

test('fake with override', function (): void {
    $response = DeleteResponse::fake([
        'id' => 'curie:ft-1234',
    ]);

    expect($response)
        ->id->toBe('curie:ft-1234');
});
