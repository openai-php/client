<?php

use OpenAI\Responses\Completions\CreateResponse;
use OpenAI\Responses\Completions\CreateResponseChoice;
use OpenAI\Responses\Completions\CreateResponseUsage;
use OpenAI\Responses\Meta\MetaInformation;

test('from', function (): void {
    $completion = CreateResponse::from(completion(), meta());

    expect($completion)
        ->toBeInstanceOf(CreateResponse::class)
        ->id->toBe('cmpl-5uS6a68SwurhqAqLBpZtibIITICna')
        ->object->toBe('text_completion')
        ->created->toBe(1664136088)
        ->model->toBe('davinci')
        ->choices->toBeArray()->toHaveCount(1)
        ->choices->each->toBeInstanceOf(CreateResponseChoice::class)
        ->usage->toBeInstanceOf(CreateResponseUsage::class)
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('as array accessible', function (): void {
    $completion = CreateResponse::from(completion(), meta());

    expect($completion['id'])->toBe('cmpl-5uS6a68SwurhqAqLBpZtibIITICna');
});

test('to array', function (): void {
    $completion = CreateResponse::from(completion(), meta());

    expect($completion->toArray())
        ->toBeArray()
        ->toBe(completion());
});

test('fake', function (): void {
    $response = CreateResponse::fake();

    expect($response)
        ->id->toBe('cmpl-uqkvlQyYK7bGYrRHQ0eXlWi7');
});

test('fake with override', function (): void {
    $response = CreateResponse::fake([
        'id' => 'cmpl-1234',
        'choices' => [
            [
                'text' => 'awesome!',
            ],
        ],
    ]);

    expect($response)
        ->id->toBe('cmpl-1234')
        ->and($response->choices[0])
        ->text->toBe('awesome!')
        ->index->toBe(0);
});

test('fake can not add inexistent properties', function (): void {
    $response = CreateResponse::fake([
        'id' => 'cmpl-1234',
        'something' => 'else',
    ]);

    expect($response)
        ->id->toBe('cmpl-1234')
        ->something->toBeNull();
});

test('from with system fingerprint', function (): void {
    $completion = CreateResponse::from(completionWithSystemFingerprint(), meta());

    expect($completion->systemFingerprint)->toBe('fp_44709d6fcb')
        ->and($completion->toArray())->toBe(completionWithSystemFingerprint());
});

test('from without system fingerprint', function (): void {
    $completion = CreateResponse::from(completion(), meta());

    expect($completion->systemFingerprint)->toBeNull()
        ->and($completion->toArray())->not->toHaveKey('system_fingerprint');
});
