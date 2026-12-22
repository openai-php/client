<?php

use OpenAI\Resources\FineTuning;
use OpenAI\Responses\FineTuning\ListJobEventsResponse;
use OpenAI\Responses\FineTuning\ListJobsResponse;
use OpenAI\Responses\FineTuning\RetrieveJobResponse;
use OpenAI\Testing\ClientFake;

it('records a fine tuning job create request', function (): void {
    $fake = new ClientFake([
        RetrieveJobResponse::fake(),
    ]);

    $fake->fineTuning()->createJob([
        'training_file' => 'file-abc123',
        'model' => 'gpt-3.5-turbo-0613',
    ]);

    $fake->assertSent(FineTuning::class, function ($method, $parameters): bool {
        return $method === 'createJob' &&
            $parameters['model'] === 'gpt-3.5-turbo-0613' &&
            $parameters['training_file'] === 'file-abc123';
    });
});

it('records a fine tuning job retrieve request', function (): void {
    $fake = new ClientFake([
        RetrieveJobResponse::fake(),
    ]);

    $fake->fineTuning()->retrieveJob('ft-AF1WoRqd3aJAHsqc9NY7iL8F');

    $fake->assertSent(FineTuning::class, function ($method, $parameters): bool {
        return $method === 'retrieveJob' &&
            $parameters === 'ft-AF1WoRqd3aJAHsqc9NY7iL8F';
    });
});

it('records a fine tuning job cancel request', function (): void {
    $fake = new ClientFake([
        RetrieveJobResponse::fake(),
    ]);

    $fake->fineTuning()->cancelJob('ft-AF1WoRqd3aJAHsqc9NY7iL8F');

    $fake->assertSent(FineTuning::class, function ($method, $parameters): bool {
        return $method === 'cancelJob' &&
            $parameters === 'ft-AF1WoRqd3aJAHsqc9NY7iL8F';
    });
});

it('records a fine tuning job list request', function (): void {
    $fake = new ClientFake([
        ListJobsResponse::fake(),
    ]);

    $fake->fineTuning()->listJobs();

    $fake->assertSent(FineTuning::class, function ($method): bool {
        return $method === 'listJobs';
    });
});

it('records a fine tuning list job events request', function (): void {
    $fake = new ClientFake([
        ListJobEventsResponse::fake(),
    ]);

    $fake->fineTuning()->listJobEvents('ft-AF1WoRqd3aJAHsqc9NY7iL8F');

    $fake->assertSent(FineTuning::class, function ($method, $parameters): bool {
        return $method === 'listJobEvents' &&
            $parameters === 'ft-AF1WoRqd3aJAHsqc9NY7iL8F';
    });
});
