<?php

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response as PsrResponse;
use OpenAI\Responses\ContentProvenanceChecks\CreateResponse;
use OpenAI\Responses\ContentProvenanceChecks\CreateResponseC2paResult;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\ValueObjects\Transporter\Response;

test('create', function (): void {
    $client = mockClient('POST', 'content_provenance_checks', [
        'file' => fileResourceResource(),
    ], Response::from(contentProvenanceCheckResource(), metaHeaders()), validateParams: false);

    $result = $client->contentProvenanceChecks()->create([
        'file' => fileResourceResource(),
    ]);

    expect($result)
        ->toBeInstanceOf(CreateResponse::class)
        ->results->toHaveCount(2);

    expect($result->results[0])->toBeInstanceOf(CreateResponseC2paResult::class);

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('create sends the file as multipart form data', function (): void {
    $history = [];
    $stack = HandlerStack::create(new MockHandler([
        new PsrResponse(200, ['Content-Type' => 'application/json'], json_encode(contentProvenanceCheckResource())),
    ]));
    $stack->push(Middleware::history($history));

    $client = OpenAI::factory()
        ->withApiKey('foo')
        ->withHttpClient(new GuzzleClient(['handler' => $stack]))
        ->make();

    $client->contentProvenanceChecks()->create(['file' => fopen(__DIR__.'/../Fixtures/ContentProvenanceCheck.php', 'r')]);

    $request = $history[0]['request'];

    expect($request->getMethod())->toBe('POST')
        ->and($request->getUri()->getPath())->toBe('/v1/content_provenance_checks')
        ->and($request->getHeaderLine('Content-Type'))->toStartWith('multipart/form-data; boundary=')
        ->and((string) $request->getBody())->toContain('name="file"; filename="ContentProvenanceCheck.php"');
});
