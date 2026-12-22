<?php

use OpenAI\Responses\FineTunes\ListEventsResponse;
use OpenAI\Responses\FineTunes\RetrieveResponseEvent;
use OpenAI\Responses\Meta\MetaInformation;

test('from', function (): void {
    $response = ListEventsResponse::from(fineTuneListEventsResource(), meta());

    expect($response)
        ->toBeInstanceOf(ListEventsResponse::class)
        ->object->toBe('list')
        ->data->toBeArray()->toHaveCount(2)
        ->data->each->toBeInstanceOf(RetrieveResponseEvent::class)
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('as array accessible', function (): void {
    $response = ListEventsResponse::from(fineTuneListEventsResource(), meta());

    expect($response['object'])->toBe('list');
});

test('to array', function (): void {
    $response = ListEventsResponse::from(fineTuneListEventsResource(), meta());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(fineTuneListEventsResource());
});

test('fake', function (): void {
    $response = ListEventsResponse::fake();

    expect($response)
        ->object->toBe('list')
        ->and($response['data'][0])
        ->level->toBe('info');
});

test('fake with override', function (): void {
    $response = ListEventsResponse::fake([
        'data' => [
            [
                'level' => 'error',
            ],
        ],
    ]);

    expect($response)
        ->object->toBe('list')
        ->and($response['data'][0])
        ->level->toBe('error');
});
