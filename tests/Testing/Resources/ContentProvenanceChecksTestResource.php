<?php

use OpenAI\Resources\ContentProvenanceChecks;
use OpenAI\Responses\ContentProvenanceChecks\CreateResponse;
use OpenAI\Testing\ClientFake;

it('records a content provenance check create request', function (): void {
    $fake = new ClientFake([
        CreateResponse::fake(),
    ]);

    $fake->contentProvenanceChecks()->create([
        'file' => 'file contents',
    ]);

    $fake->assertSent(ContentProvenanceChecks::class, function ($method, $parameters): bool {
        return $method === 'create' &&
            $parameters['file'] === 'file contents';
    });
});
