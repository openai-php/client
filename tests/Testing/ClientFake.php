<?php

use GuzzleHttp\Psr7\Response;
use OpenAI\Exceptions\ErrorException;
use OpenAI\Resources\Completions;
use OpenAI\Responses\Completions\CreateResponse;
use OpenAI\Testing\ClientFake;
use PHPUnit\Framework\ExpectationFailedException;

it('returns a fake response', function (): void {
    $fake = new ClientFake([
        CreateResponse::fake([
            'choices' => [
                [
                    'text' => 'awesome!',
                ],
            ],
        ]),
    ]);

    $completion = $fake->completions()->create([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => 'PHP is ',
    ]);

    expect($completion['choices'][0]['text'])->toBe('awesome!');
});

it('records calls made through a client configured with http headers', function (): void {
    $fake = new ClientFake([CreateResponse::fake()]);

    $fake->withHttpHeaders(['X-Request-Id' => 'test-request'])->completions()->create([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => 'PHP is ',
    ]);

    $fake->assertSent(Completions::class, 1);
});

it('returns fake meta data', function (): void {
    $fake = new ClientFake([
        CreateResponse::fake(),
    ]);

    $completion = $fake->completions()->create([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => 'PHP is ',
    ]);

    expect($completion->meta())
        ->requestId->toBe('3813fa4fa3f17bdf0d7654f0f49ebab4')
        ->openai->model->toBe('gpt-3.5-turbo-instruct')
        ->openai->organization->toBe('org-1234')
        ->openai->processingMs->toBe(410)
        ->openai->version->toBe('2020-10-01')
        ->requestLimit->limit->toBe(3000)
        ->requestLimit->remaining->toBe(2999)
        ->requestLimit->reset->toBe('20ms')
        ->tokenLimit->limit->toBe(250000)
        ->tokenLimit->remaining->toBe(249989)
        ->tokenLimit->reset->toBe('2ms');
});

it('throws fake exceptions', function (): void {
    $fake = new ClientFake([
        new ErrorException([
            'message' => 'The model `gpt-1` does not exist',
            'type' => 'invalid_request_error',
            'code' => null,
        ], new Response(404)),
    ]);

    $fake->completions()->create([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => 'PHP is ',
    ]);
})->throws(ErrorException::class, 'The model `gpt-1` does not exist');

it('throws an exception if there is no more fake response', function (): void {
    $fake = new ClientFake([
        CreateResponse::fake(),
    ]);

    $fake->completions()->create([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => 'PHP is ',
    ]);

    $fake->completions()->create([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => 'PHP is ',
    ]);
})->throws('No fake responses left');

it('allows to add more responses', function (): void {
    $fake = new ClientFake([
        CreateResponse::fake([
            'id' => 'cmpl-1',
        ]),
    ]);

    $completion = $fake->completions()->create([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => 'PHP is ',
    ]);

    expect($completion)
        ->id->toBe('cmpl-1');

    $fake->addResponses([
        CreateResponse::fake([
            'id' => 'cmpl-2',
        ]),
    ]);

    $completion = $fake->completions()->create([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => 'PHP is ',
    ]);

    expect($completion)
        ->id->toBe('cmpl-2');
});

it('asserts a request was sent', function (): void {
    $fake = new ClientFake([
        CreateResponse::fake(),
    ]);

    $fake->completions()->create([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => 'PHP is ',
    ]);

    $fake->assertSent(Completions::class, function ($method, $parameters): bool {
        return $method === 'create' &&
            $parameters['model'] === 'gpt-3.5-turbo-instruct' &&
            $parameters['prompt'] === 'PHP is ';
    });
});

it('throws an exception if a request was not sent', function (): void {
    $fake = new ClientFake([
        CreateResponse::fake(),
    ]);

    $fake->assertSent(Completions::class, function ($method, $parameters): bool {
        return $method === 'create' &&
            $parameters['model'] === 'gpt-3.5-turbo-instruct' &&
            $parameters['prompt'] === 'PHP is ';
    });
})->throws(ExpectationFailedException::class);

it('asserts a request was sent on the resource', function (): void {
    $fake = new ClientFake([
        CreateResponse::fake(),
    ]);

    $fake->completions()->create([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => 'PHP is ',
    ]);

    $fake->completions()->assertSent(function ($method, $parameters): bool {
        return $method === 'create' &&
            $parameters['model'] === 'gpt-3.5-turbo-instruct' &&
            $parameters['prompt'] === 'PHP is ';
    });
});

it('asserts a request was sent n times', function (): void {
    $fake = new ClientFake([
        CreateResponse::fake(),
        CreateResponse::fake(),
    ]);

    $fake->completions()->create([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => 'PHP is ',
    ]);

    $fake->completions()->create([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => 'PHP is ',
    ]);

    $fake->assertSent(Completions::class, 2);
});

it('throws an exception if a request was not sent n times', function (): void {
    $fake = new ClientFake([
        CreateResponse::fake(),
        CreateResponse::fake(),
    ]);

    $fake->completions()->create([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => 'PHP is ',
    ]);

    $fake->assertSent(Completions::class, 2);
})->throws(ExpectationFailedException::class);

it('asserts a request was not sent', function (): void {
    $fake = new ClientFake;

    $fake->assertNotSent(Completions::class);
});

it('throws an exception if an unexpected request was sent', function (): void {
    $fake = new ClientFake([
        CreateResponse::fake(),
    ]);

    $fake->completions()->create([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => 'PHP is ',
    ]);

    $fake->assertNotSent(Completions::class);
})->throws(ExpectationFailedException::class);

it('asserts a request was not sent on the resource', function (): void {
    $fake = new ClientFake([
        CreateResponse::fake(),
    ]);

    $fake->completions()->assertNotSent();
});

it('asserts no request was sent', function (): void {
    $fake = new ClientFake;

    $fake->assertNothingSent();
});

it('throws an exception if any request was sent when non was expected', function (): void {
    $fake = new ClientFake([
        CreateResponse::fake(),
    ]);

    $fake->completions()->create([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => 'PHP is ',
    ]);

    $fake->assertNothingSent();
})->throws(ExpectationFailedException::class);
