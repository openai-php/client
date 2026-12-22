<?php

use OpenAI\Responses\ContentProvenanceChecks\CreateResponse;
use OpenAI\Responses\ContentProvenanceChecks\CreateResponseC2paResult;
use OpenAI\Responses\ContentProvenanceChecks\CreateResponseSynthIdResult;
use OpenAI\Responses\Meta\MetaInformation;

test('from', function (): void {
    $response = CreateResponse::from(contentProvenanceCheckResource(), meta());

    expect($response)
        ->toBeInstanceOf(CreateResponse::class)
        ->object->toBe('content_provenance_check')
        ->createdAt->toBe(1778000000)
        ->results->toHaveCount(2)
        ->meta()->toBeInstanceOf(MetaInformation::class);

    expect($response->results[0])
        ->toBeInstanceOf(CreateResponseC2paResult::class)
        ->type->toBe('c2pa')
        ->outcome->toBe('detected')
        ->validationState->toBe('trusted')
        ->issuer->toBe('OpenAI OpCo, LLC')
        ->model->toBe('gpt-image')
        ->generatedAt->toBe('2026-07-27T18:34:12Z');

    expect($response->results[1])
        ->toBeInstanceOf(CreateResponseSynthIdResult::class)
        ->type->toBe('synthid')
        ->outcome->toBe('not_detected')
        ->model->toBeNull()
        ->generatedAt->toBeNull();
});

test('from a file without a manifest', function (): void {
    $response = CreateResponse::from([
        'object' => 'content_provenance_check',
        'created_at' => 1778000000,
        'results' => [['type' => 'c2pa', 'outcome' => 'not_detected', 'validation_state' => 'not_present']],
    ], meta());

    expect($response->results)->toHaveCount(1)
        ->and($response->results[0])
        ->validationState->toBe('not_present')
        ->issuer->toBeNull()
        ->model->toBeNull()
        ->generatedAt->toBeNull();
});

test('as array accessible', function (): void {
    $response = CreateResponse::from(contentProvenanceCheckResource(), meta());

    expect($response['results'][0]['issuer'])->toBe('OpenAI OpCo, LLC');
});

test('to array', function (): void {
    $response = CreateResponse::from(contentProvenanceCheckResource(), meta());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(contentProvenanceCheckResource());
});

test('fake', function (): void {
    $response = CreateResponse::fake();

    expect($response->results[0]->outcome)->toBe('detected');
});

test('fake with override', function (): void {
    $response = CreateResponse::fake(['results' => [['type' => 'c2pa', 'outcome' => 'not_detected', 'validation_state' => 'not_present', 'issuer' => null, 'model' => null, 'generated_at' => null]]]);

    expect($response->results[0])
        ->outcome->toBe('not_detected')
        ->issuer->toBeNull();
});
