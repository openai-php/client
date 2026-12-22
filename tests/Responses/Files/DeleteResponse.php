<?php

use OpenAI\Responses\Files\DeleteResponse;
use OpenAI\Responses\Meta\MetaInformation;

test('from', function (): void {
    $result = DeleteResponse::from(fileDeleteResource(), meta());

    expect($result)
        ->id->toBe('file-XjGxS3KTG0uNmNOK362iJua3')
        ->object->toBe('file')
        ->deleted->toBe(true)
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('as array accessible', function (): void {
    $result = DeleteResponse::from(fileDeleteResource(), meta());

    expect($result['id'])->toBe('file-XjGxS3KTG0uNmNOK362iJua3');
});

test('to array', function (): void {
    $result = DeleteResponse::from(fileDeleteResource(), meta());

    expect($result->toArray())
        ->toBe(fileDeleteResource());
});

test('fake', function (): void {
    $response = DeleteResponse::fake();

    expect($response)
        ->id->toBe('file-XjGxS3KTG0uNmNOK362iJua3')
        ->deleted->toBe(true);
});

test('fake with override', function (): void {
    $response = DeleteResponse::fake([
        'id' => 'file-1234',
        'deleted' => false,
    ]);

    expect($response)
        ->id->toBe('file-1234')
        ->deleted->toBe(false);
});
