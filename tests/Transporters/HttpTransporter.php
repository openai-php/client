<?php

use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\ServerException as GuzzleServerException;
use GuzzleHttp\Psr7\PumpStream;
use GuzzleHttp\Psr7\Request as Psr7Request;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;
use OpenAI\Client;
use OpenAI\Enums\Transporter\ContentType;
use OpenAI\Exceptions\ErrorException;
use OpenAI\Exceptions\RateLimitException;
use OpenAI\Exceptions\ServerException;
use OpenAI\Exceptions\TransporterException;
use OpenAI\Exceptions\UnserializableResponse;
use OpenAI\Responses\Models\ListResponse;
use OpenAI\Transporters\HttpTransporter;
use OpenAI\ValueObjects\ApiKey;
use OpenAI\ValueObjects\Transporter\BaseUri;
use OpenAI\ValueObjects\Transporter\Headers;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\QueryParams;
use PHPUnit\Framework\Assert;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

beforeEach(function () {
    $this->client = Mockery::mock(ClientInterface::class);

    $apiKey = ApiKey::from('foo');

    $this->http = new HttpTransporter(
        $this->client,
        BaseUri::from('api.openai.com/v1'),
        Headers::withAuthorization($apiKey)->withContentType(ContentType::JSON),
        QueryParams::create()->withParam('foo', 'bar'),
        fn (RequestInterface $request): ResponseInterface => $this->client->sendAsyncRequest($request, ['stream' => true]),
    );
});

test('request object', function (string $requestMethod) {
    $payload = Payload::list('models');

    $response = new Response(200, ['Content-Type' => 'application/json; charset=utf-8', ...metaHeaders()], json_encode([
        'qdwq',
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->withArgs(function (Psr7Request $request): bool {
            expect($request->getMethod())->toBe('GET')
                ->and($request->getUri())
                ->getHost()->toBe('api.openai.com')
                ->getScheme()->toBe('https')
                ->getPath()->toBe('/v1/models');

            return true;
        })->andReturn($response);

    $this->http->{$requestMethod}($payload);
})->with('request methods');

test('request object response', function (string $requestMethod) {
    $payload = Payload::list('models');

    $response = new Response(200, ['Content-Type' => 'application/json; charset=utf-8', ...metaHeaders()], json_encode([
        [
            'text' => 'Hey!',
            'index' => 0,
            'logprobs' => null,
            'finish_reason' => 'length',
        ],
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    $response = $this->http->{$requestMethod}($payload);

    expect($response->data())->toBe([
        [
            'text' => 'Hey!',
            'index' => 0,
            'logprobs' => null,
            'finish_reason' => 'length',
        ],
    ]);
})->with('request methods');

test('request object server user errors', function (string $requestMethod) {
    $payload = Payload::list('models');

    $response = new Response(401, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        'error' => [
            'message' => 'Incorrect API key provided: foo. You can find your API key at https://platform.openai.com.',
            'type' => 'invalid_request_error',
            'param' => null,
            'code' => 'invalid_api_key',
        ],
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->{$requestMethod}($payload))
        ->toThrow(function (ErrorException $e) {
            expect($e->getMessage())->toBe('Incorrect API key provided: foo. You can find your API key at https://platform.openai.com.')
                ->and($e->getErrorMessage())->toBe('Incorrect API key provided: foo. You can find your API key at https://platform.openai.com.')
                ->and($e->getErrorCode())->toBe('invalid_api_key')
                ->and($e->getErrorType())->toBe('invalid_request_error')
                ->and($e->getStatusCode())->toBe(401);
        });
})->with('request methods');

test('request object mismatched project error', function (string $requestMethod) {
    $payload = Payload::list('models');

    $response = new Response(401, ['Content-Type' => 'text/plain; charset=utf-8'], json_encode([
        'error' => [
            'message' => 'OpenAI-Project header should match project for API key',
            'type' => 'invalid_request_error',
            'code' => 'mismatched_project',
            'param' => null,
        ],
        'status' => 401,
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->{$requestMethod}($payload))
        ->toThrow(function (ErrorException $e) {
            expect($e->getMessage())->toBe('OpenAI-Project header should match project for API key')
                ->and($e->getErrorMessage())->toBe('OpenAI-Project header should match project for API key')
                ->and($e->getErrorCode())->toBe('mismatched_project')
                ->and($e->getErrorType())->toBe('invalid_request_error')
                ->and($e->getStatusCode())->toBe(401);
        });
})->with('request methods');

test('request object server errors', function () {
    $payload = Payload::create('completions', ['model' => 'gpt-4']);

    $response = new Response(401, ['Content-Type' => 'application/json'], json_encode([
        'error' => [
            'message' => 'That model is currently overloaded with other requests. You can ...',
            'type' => 'server_error',
            'param' => null,
            'code' => null,
        ],
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->requestObject($payload))
        ->toThrow(function (ErrorException $e) {
            expect($e->getMessage())->toBe('That model is currently overloaded with other requests. You can ...')
                ->and($e->getErrorMessage())->toBe('That model is currently overloaded with other requests. You can ...')
                ->and($e->getErrorCode())->toBeNull()
                ->and($e->getErrorType())->toBe('server_error');
        });
});

test('error code may be null', function (string $requestMethod) {
    $payload = Payload::create('completions', ['model' => 'gpt-42']);

    $response = new Response(404, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        'error' => [
            'message' => 'The model `gpt-42` does not exist',
            'type' => 'invalid_request_error',
            'param' => null,
            'code' => null,
        ],
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->{$requestMethod}($payload))
        ->toThrow(function (ErrorException $e) {
            expect($e->getMessage())->toBe('The model `gpt-42` does not exist')
                ->and($e->getErrorMessage())->toBe('The model `gpt-42` does not exist')
                ->and($e->getErrorCode())->toBeNull()
                ->and($e->getErrorType())->toBe('invalid_request_error');
        });
})->with('request methods');

test('error code may be integer', function (string $requestMethod) {
    $payload = Payload::create('completions', ['model' => 'gpt-42']);

    $response = new Response(404, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        'error' => [
            'message' => 'The model `gpt-42` does not exist',
            'type' => 'invalid_request_error',
            'param' => null,
            'code' => 123,
        ],
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->{$requestMethod}($payload))
        ->toThrow(function (ErrorException $e) {
            expect($e->getMessage())->toBe('The model `gpt-42` does not exist')
                ->and($e->getErrorMessage())->toBe('The model `gpt-42` does not exist')
                ->and($e->getErrorCode())->toBe(123)
                ->and($e->getErrorType())->toBe('invalid_request_error');
        });
})->with('request methods');

test('error code may be string for no permission', function (string $requestMethod) {
    $payload = Payload::create('completions', ['model' => 'gpt-42']);

    $response = new Response(404, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        'error' => 'You have insufficient permissions for this operation. Missing scopes: api.model.read',
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->{$requestMethod}($payload))
        ->toThrow(function (ErrorException $e) {
            expect($e->getMessage())->toBe('You have insufficient permissions for this operation. Missing scopes: api.model.read')
                ->and($e->getErrorMessage())->toBe('You have insufficient permissions for this operation. Missing scopes: api.model.read')
                ->and($e->getErrorCode())->toBeNull()
                ->and($e->getErrorType())->toBeNull();
        });
})->with('request methods');

test('error code may have only message', function (string $requestMethod) {
    $payload = Payload::create('completions', ['model' => 'gpt-42']);

    $response = new Response(404, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        'error' => [
            'message' => 'The engine is currently overloaded, please try again later',
        ],
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->{$requestMethod}($payload))
        ->toThrow(function (ErrorException $e) {
            expect($e->getMessage())->toBe('The engine is currently overloaded, please try again later')
                ->and($e->getErrorMessage())->toBe('The engine is currently overloaded, please try again later')
                ->and($e->getErrorCode())->toBeNull()
                ->and($e->getErrorType())->toBeNull();
        });
})->with('request methods');

test('error type may be null on 429', function (string $requestMethod) {
    $payload = Payload::list('models');

    $response = new Response(429, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        'error' => [
            'message' => 'You exceeded your current quota, please check',
            'type' => null,
            'param' => null,
            'code' => 'quota_exceeded',
        ],
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->{$requestMethod}($payload))
        ->toThrow(RateLimitException::class);
})->with('request methods');

test('429 may not follow OpenAI structure', function (string $requestMethod) {
    $payload = Payload::list('models');

    $response = new Response(429, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        'message' => 'Requests rate limit exceeded',
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->{$requestMethod}($payload))
        ->toThrow(RateLimitException::class);
})->with('request methods');

test('error message may be an array', function (string $requestMethod) {
    $payload = Payload::create('completions', ['model' => 'gpt-4']);

    $response = new Response(404, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        'error' => [
            'message' => [
                'Invalid schema for function \'get_current_weather\':',
                'In context=(\'properties\', \'location\'), array schema missing items',
            ],
            'type' => 'invalid_request_error',
            'param' => null,
            'code' => null,
        ],
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->{$requestMethod}($payload))
        ->toThrow(function (ErrorException $e) {
            expect($e->getMessage())->toBe('Invalid schema for function \'get_current_weather\':'.PHP_EOL.'In context=(\'properties\', \'location\'), array schema missing items')
                ->and($e->getErrorMessage())->toBe('Invalid schema for function \'get_current_weather\':'.PHP_EOL.'In context=(\'properties\', \'location\'), array schema missing items')
                ->and($e->getErrorCode())->toBeNull()
                ->and($e->getErrorType())->toBe('invalid_request_error');
        });
})->with('request methods');

test('error may be an nested array', function (string $requestMethod) {
    $payload = Payload::create('completions', ['model' => 'gpt-4']);

    $response = new Response(404, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        [
            'error' => [
                'message' => 'The engine is currently overloaded, please try again later',
                'type' => 'invalid_request_error',
                'param' => null,
                'code' => null,
            ],
        ],
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->{$requestMethod}($payload))
        ->toThrow(function (ErrorException $e) {
            expect($e->getMessage())->toBe('The engine is currently overloaded, please try again later')
                ->and($e->getErrorMessage())->toBe('The engine is currently overloaded, please try again later')
                ->and($e->getErrorCode())->toBeNull()
                ->and($e->getErrorType())->toBe('invalid_request_error');
        });
})->with('request methods');

test('error type may be a gemini status', function (string $requestMethod) {
    $payload = Payload::create('chat/completions', ['model' => 'gemini-2.5-flash', 'ddd' => 'auto']);

    $response = new Response(400, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        [
            'error' => [
                'code' => 400,
                'message' => 'Invalid JSON payload received. Unknown name "ddd": Cannot find field.',
                'status' => 'INVALID_ARGUMENT',
                'details' => [
                    [
                        '@type' => 'type.googleapis.com/google.rpc.BadRequest',
                        'fieldViolations' => [
                            ['description' => 'Unknown name "ddd": Cannot find field.'],
                        ],
                    ],
                ],
            ],
        ],
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->$requestMethod($payload))
        ->toThrow(function (ErrorException $e) {
            expect($e->getMessage())->toBe('Invalid JSON payload received. Unknown name "ddd": Cannot find field.')
                ->and($e->getErrorMessage())->toBe('Invalid JSON payload received. Unknown name "ddd": Cannot find field.')
                ->and($e->getErrorType())->toBe('INVALID_ARGUMENT')
                ->and($e->getErrorCode())->toBe(400)
                ->and($e->getStatusCode())->toBe(400);
        });
})->with('request methods');

test('error type ignores a status that is not a string', function (string $requestMethod) {
    $payload = Payload::list('models');

    $response = new Response(400, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        'error' => [
            'message' => 'The response was filtered',
            'type' => null,
            'code' => 'content_filter',
            'status' => 400,
        ],
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->$requestMethod($payload))
        ->toThrow(function (ErrorException $e) {
            expect($e->getErrorType())->toBeNull()
                ->and($e->getErrorCode())->toBe('content_filter');
        });
})->with('request methods');

test('error type prefers type over status', function (string $requestMethod) {
    $payload = Payload::list('models');

    $response = new Response(400, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        'error' => [
            'message' => 'Invalid request',
            'type' => 'invalid_request_error',
            'status' => 'INVALID_ARGUMENT',
            'code' => null,
        ],
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->$requestMethod($payload))
        ->toThrow(function (ErrorException $e) {
            expect($e->getErrorType())->toBe('invalid_request_error');
        });
})->with('request methods');

test('error message may be empty', function (string $requestMethod) {
    $payload = Payload::create('completions', ['model' => 'gpt-4']);

    $response = new Response(404, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        'error' => [
            'message' => '',
            'type' => 'invalid_request_error',
            'param' => null,
            'code' => 'invalid_api_key',
        ],
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->{$requestMethod}($payload))
        ->toThrow(function (ErrorException $e) {
            expect($e->getMessage())->toBe('invalid_api_key')
                ->and($e->getErrorMessage())->toBe('invalid_api_key')
                ->and($e->getErrorCode())->toBe('invalid_api_key')
                ->and($e->getErrorType())->toBe('invalid_request_error');
        });
})->with('request methods');

test('error message may be empty and code is an integer', function (string $requestMethod) {
    $payload = Payload::create('completions', ['model' => 'gpt-4']);

    $response = new Response(404, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        'error' => [
            'message' => '',
            'type' => 'invalid_request_error',
            'param' => null,
            'code' => 123,
        ],
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->{$requestMethod}($payload))
        ->toThrow(function (ErrorException $e) {
            expect($e->getMessage())->toBe('123')
                ->and($e->getErrorMessage())->toBe('123')
                ->and($e->getErrorCode())->toBe(123)
                ->and($e->getErrorType())->toBe('invalid_request_error');
        });
})->with('request methods');

test('error message and code may be empty', function (string $requestMethod) {
    $payload = Payload::create('completions', ['model' => 'gpt-4']);

    $response = new Response(404, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        'error' => [
            'message' => '',
            'type' => 'invalid_request_error',
            'param' => null,
            'code' => null,
        ],
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->{$requestMethod}($payload))
        ->toThrow(function (ErrorException $e) {
            expect($e->getMessage())->toBe('Unknown error')
                ->and($e->getErrorMessage())->toBe('Unknown error')
                ->and($e->getErrorCode())->toBeNull()
                ->and($e->getErrorType())->toBe('invalid_request_error');
        });
})->with('request methods');

test('client errors without an error key', function (string $requestMethod, string $contents, string $message, ?string $type = null, string|int|null $code = null) {
    $response = new Response(404, ['Content-Type' => 'application/json'], $contents);

    $this->client
        ->shouldReceive($requestMethod === 'requestStream' ? 'sendAsyncRequest' : 'sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->{$requestMethod}(Payload::list('models')))->toThrow(function (ErrorException $e) use ($message, $type, $code, $response) {
        expect($e->getErrorMessage())->toBe($message)
            ->and($e->getErrorType())->toBe($type)
            ->and($e->getErrorCode())->toBe($code)
            ->and($e->getStatusCode())->toBe(404)
            ->and($e->response)->toBe($response);
    });
})->with(['requestObject', 'requestStringOrObject', 'requestContent', 'requestStream'])->with([
    'detail' => ['{"detail":"Not Found"}', 'Not Found'],
    'message' => ['{"object":"error","message":"The model does not exist.","type":"NotFoundError","code":404}', 'The model does not exist.', 'NotFoundError', 404],
    'validation details' => ['{"detail":[{"loc":["body","model"],"msg":"field required"}]}', 'Unexpected HTTP status 404.'],
    'empty object' => ['{}', 'Unexpected HTTP status 404.'],
    'error flag' => ['{"error":true}', 'Unexpected HTTP status 404.'],
    'error flag with a message' => ['{"error":true,"message":"Not Found","code":"not_found"}', 'Not Found', null, 'not_found'],
    'unexpected type and code' => ['{"message":"Not Found","type":1,"code":[404]}', 'Not Found'],
    'string' => ['"Not Found"', 'Unexpected HTTP status 404.'],
]);

test('request object client errors', function (string $requestMethod) {
    $payload = Payload::list('models');

    $baseUri = BaseUri::from('api.openai.com');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andThrow(new ConnectException('Could not resolve host.', $payload->toRequest($baseUri, $headers, $queryParams)));

    expect(fn () => $this->http->{$requestMethod}($payload))->toThrow(function (TransporterException $e) {
        expect($e->getMessage())->toBe('Could not resolve host.')
            ->and($e->getCode())->toBe(0)
            ->and($e->getPrevious())->toBeInstanceOf(ConnectException::class);
    });
})->with('request methods');

test('request object client error in response', function (string $requestMethod) {
    $payload = Payload::list('models');

    $baseUri = BaseUri::from('api.openai.com');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andThrow(new ClientException(
            message: 'Could not resolve host.',
            request: $payload->toRequest($baseUri, $headers, $queryParams),
            response: new Response(401, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
                'error' => [
                    'message' => 'Incorrect API key provided: foo. You can find your API key at https://platform.openai.com.',
                    'type' => 'invalid_request_error',
                    'param' => null,
                    'code' => 'invalid_api_key',
                ],
            ]))
        ));

    expect(fn () => $this->http->{$requestMethod}($payload))->toThrow(function (ErrorException $e) {
        expect($e->getMessage())
            ->toBe('Incorrect API key provided: foo. You can find your API key at https://platform.openai.com.');
    });
})->with('request methods');

test('request object serialization errors', function (string $requestMethod) {
    $payload = Payload::list('models');

    $response = new Response(200, ['Content-Type' => 'application/json; charset=utf-8'], 'err');

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    $this->http->{$requestMethod}($payload);
})->with('request methods')->throws(UnserializableResponse::class, 'Syntax error', 0);

test('request object invalid server 404 html', function () {
    $payload = Payload::list('models');

    $response = new Response(404, ['Content-Type' => 'text/plain; charset=utf-8'], '404 page not found');

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    $response = $this->http->requestObject($payload);
    ListResponse::from($response->data(), $response->meta());
})->throws(UnserializableResponse::class, 'Syntax error', 0);

test('unserializable response has the status code', function (int $statusCode) {
    $payload = Payload::list('models');

    $response = new Response(
        $statusCode,
        ['Content-Type' => 'text/html'],
        '<html><head><title>413 Request Entity Too Large</title></head><body><center><h1>413 Request Entity Too Large</h1></center></body></html>'
    );

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->requestObject($payload))->toThrow(function (UnserializableResponse $e) use ($statusCode, $response) {
        expect($e)
            ->getStatusCode()->toBe($statusCode)
            ->response->toBe($response);
    });
})->with([200, 403, 413]);

test('unserializable response names the error status in its message', function (int $statusCode, string $contentType, string $contents, ?string $suffix) {
    $response = new Response($statusCode, array_filter(['Content-Type' => $contentType]), $contents);

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->requestObject(Payload::list('models')))->toThrow(function (UnserializableResponse $e) use ($statusCode, $suffix) {
        // The JSON error itself differs between PHP versions ("Syntax error", "Syntax error near location 1:1").
        expect($e->getMessage())->toStartWith('Syntax error')
            ->and($e->getStatusCode())->toBe($statusCode);

        $suffix === null
            ? expect($e->getMessage())->not->toContain('(HTTP')
            : expect($e->getMessage())->toEndWith($suffix);
    });
})->with([
    'empty 404' => [404, '', '', ' (HTTP 404)'],
    'plain text 403' => [403, 'text/plain', 'RBAC: access denied', ' (HTTP 403)'],
    'successful status' => [200, 'application/json', 'err', null],
]);

test('request string or object text', function () {
    $payload = Payload::upload('audio/transcriptions', []);

    $response = new Response(200, ['Content-Type' => 'text/plain; charset=utf-8', ...metaHeaders()], 'Hello, how are you?');

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    $response = $this->http->requestStringOrObject($payload);

    expect($response->data())->toBe('Hello, how are you?');
});

test('request string or object client error text', function () {
    $response = new Response(403, ['Content-Type' => 'text/plain; charset=utf-8'], 'Access denied');

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->requestStringOrObject(Payload::upload('audio/transcriptions', [])))->toThrow(function (ErrorException $e) use ($response) {
        expect($e->getErrorMessage())->toBe('Unexpected HTTP status 403.')
            ->and($e->response)->toBe($response);
    });
});

test('request content', function () {
    $payload = Payload::list('models');

    $response = new Response(200, [], json_encode([
        'qdwq',
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->withArgs(function (Psr7Request $request): bool {
            expect($request->getMethod())->toBe('GET')
                ->and($request->getUri())
                ->getHost()->toBe('api.openai.com')
                ->getScheme()->toBe('https')
                ->getPath()->toBe('/v1/models');

            return true;
        })->andReturn($response);

    $this->http->requestContent($payload);
});

test('request content response', function () {
    $payload = Payload::list('models');

    $response = new Response(200, [], 'My response content');

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    $response = $this->http->requestContent($payload);

    expect($response)->toBe('My response content');
});

test('request content client errors', function () {
    $payload = Payload::list('models');

    $baseUri = BaseUri::from('api.openai.com');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andThrow(new ConnectException('Could not resolve host.', $payload->toRequest($baseUri, $headers, $queryParams)));

    expect(fn () => $this->http->requestContent($payload))->toThrow(function (TransporterException $e) {
        expect($e->getMessage())->toBe('Could not resolve host.')
            ->and($e->getCode())->toBe(0)
            ->and($e->getPrevious())->toBeInstanceOf(ConnectException::class);
    });
});

test('request content server errors', function () {
    $payload = Payload::list('models');

    $response = new Response(401, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        'error' => [
            'message' => 'Incorrect API key provided: foo. You can find your API key at https://platform.openai.com.',
            'type' => 'invalid_request_error',
            'param' => null,
            'code' => 'invalid_api_key',
        ],
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->requestContent($payload))
        ->toThrow(function (ErrorException $e) {
            expect($e->getMessage())->toBe('Incorrect API key provided: foo. You can find your API key at https://platform.openai.com.')
                ->and($e->getErrorMessage())->toBe('Incorrect API key provided: foo. You can find your API key at https://platform.openai.com.')
                ->and($e->getErrorCode())->toBe('invalid_api_key')
                ->and($e->getErrorType())->toBe('invalid_request_error');
        });
});

test('request server errors', function () {
    $payload = Payload::list('models');

    $response = new Response(503, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        'error' => [
            'code' => 503,
            'message' => 'This model is currently experiencing high demand. Spikes in demand are usually temporary. Please try again later.',
            'status' => 'UNAVAILABLE',
        ],
    ]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->requestContent($payload))
        ->toThrow(function (ServerException $e) {
            expect($e->getMessage())->toBe('Server error (HTTP 503) occurred.');
        });
});

test('request stream', function () {
    $payload = Payload::create('completions', []);

    $response = new Response(200, [], json_encode([
        'qdwq',
    ]));

    $this->client
        ->shouldReceive('sendAsyncRequest')
        ->once()
        ->withArgs(function (Psr7Request $request): bool {
            expect($request->getMethod())->toBe('POST')
                ->and($request->getUri())
                ->getHost()->toBe('api.openai.com')
                ->getScheme()->toBe('https')
                ->getPath()->toBe('/v1/completions');

            return true;
        })->andReturn($response);

    $response = $this->http->requestStream($payload);

    expect($response->getBody()->eof())
        ->toBeFalse();
});

test('request stream server errors', function () {
    $payload = Payload::create('completions', []);

    $response = new Response(401, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
        'error' => [
            'message' => 'Incorrect API key provided: foo. You can find your API key at https://platform.openai.com.',
            'type' => 'invalid_request_error',
            'param' => null,
            'code' => 'invalid_api_key',
        ],
    ]));

    $this->client
        ->shouldReceive('sendAsyncRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->requestStream($payload))
        ->toThrow(function (ErrorException $e) {
            expect($e->getMessage())->toBe('Incorrect API key provided: foo. You can find your API key at https://platform.openai.com.')
                ->and($e->getErrorMessage())->toBe('Incorrect API key provided: foo. You can find your API key at https://platform.openai.com.')
                ->and($e->getErrorCode())->toBe('invalid_api_key')
                ->and($e->getErrorType())->toBe('invalid_request_error');
        });
});

test('request stream rate limit error in response', function () {
    $payload = Payload::create('completions', []);

    $baseUri = BaseUri::from('api.openai.com');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $this->client
        ->shouldReceive('sendAsyncRequest')
        ->once()
        ->andThrow(new ClientException(
            message: 'Client error: `POST https://api.openai.com/v1/completions` resulted in a `429 Too Many Requests` response',
            request: $payload->toRequest($baseUri, $headers, $queryParams),
            response: new Response(429, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
                'error' => [
                    'message' => 'Rate limit reached for requests',
                    'type' => 'requests',
                    'param' => null,
                    'code' => 'rate_limit_exceeded',
                ],
            ]))
        ));

    expect(fn () => $this->http->requestStream($payload))
        ->toThrow(RateLimitException::class);
});

test('request stream server error in response', function () {
    $payload = Payload::create('completions', []);

    $baseUri = BaseUri::from('api.openai.com');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $this->client
        ->shouldReceive('sendAsyncRequest')
        ->once()
        ->andThrow(new GuzzleServerException(
            message: 'Server error: `POST https://api.openai.com/v1/completions` resulted in a `503 Service Unavailable` response',
            request: $payload->toRequest($baseUri, $headers, $queryParams),
            response: new Response(503, ['Content-Type' => 'application/json; charset=utf-8'], json_encode([
                'error' => [
                    'message' => 'The server is overloaded or not ready yet.',
                    'type' => 'server_error',
                    'param' => null,
                    'code' => null,
                ],
            ]))
        ));

    expect(fn () => $this->http->requestStream($payload))
        ->toThrow(function (ServerException $e) {
            expect($e->getMessage())->toBe('Server error (HTTP 503) occurred.');
        });
});

test('addHeader does not blow out headers when adding one', function () {
    $payload = Payload::list('models');

    $this->http->addHeader('X-Test', '1');

    $response = new Response(200, ['Content-Type' => 'application/json; charset=utf-8', ...metaHeaders()], json_encode(['ok' => true]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->withArgs(function (Psr7Request $request): bool {
            expect($request->getHeaderLine('Authorization'))->toBe('Bearer foo')
                ->and($request->getHeaderLine('Content-Type'))->toBe('application/json')
                ->and($request->getHeaderLine('X-Test'))->toBe('1');

            return true;
        })
        ->andReturn($response);

    $this->http->requestObject($payload);
});

test('payload headers are only sent with their own request', function () {
    $response = fn (): Response => new Response(200, ['Content-Type' => 'application/json; charset=utf-8'], json_encode(['ok' => true]));

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->withArgs(function (Psr7Request $request): bool {
            expect($request->getHeaderLine('OpenAI-Beta'))->toBe('agents=v1');

            return true;
        })
        ->andReturn($response());

    $this->client
        ->shouldReceive('sendRequest')
        ->once()
        ->withArgs(function (Psr7Request $request): bool {
            expect($request->hasHeader('OpenAI-Beta'))->toBeFalse();

            return true;
        })
        ->andReturn($response());

    $this->http->requestObject(Payload::list('agents')->withHeader('OpenAI-Beta', 'agents=v1'));
    $this->http->requestObject(Payload::list('models'));
});

test('response body read failures are transport errors', function (string $requestMethod) {
    $failure = new RuntimeException('Connection closed while reading the response body.');
    $body = new PumpStream(fn (int $length): never => throw $failure);
    $response = new Response(200, ['Content-Type' => 'application/json'], $body);

    $this->client->shouldReceive('sendRequest')->once()->andReturn($response);

    expect(fn () => $this->http->{$requestMethod}(Payload::list('models')))
        ->toThrow(function (TransporterException $exception) use ($failure) {
            expect($exception->getMessage())->toBe($failure->getMessage())
                ->and($exception->getPrevious())->toBe($failure);
        });
})->with(['requestObject', 'requestStringOrObject', 'requestContent']);

test('response body read failures preserve rate limit and server errors', function (string $requestMethod, int $status, string $exceptionClass) {
    $body = new PumpStream(function (int $length): never {
        Assert::fail('The body must not be read to classify this HTTP status.');
    });
    $response = new Response($status, ['Retry-After' => '30', 'X-Request-Id' => 'req_body_failure'], $body);

    $this->client
        ->shouldReceive($requestMethod === 'requestStream' ? 'sendAsyncRequest' : 'sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->{$requestMethod}(Payload::list('models')))
        ->toThrow(function (Exception $exception) use ($exceptionClass, $response) {
            expect($exception)->toBeInstanceOf($exceptionClass)
                ->and($exception->response)->toBe($response)
                ->and($exception->response->getHeaderLine('Retry-After'))->toBe('30');
        });
})->with(['requestObject', 'requestStringOrObject', 'requestContent', 'requestStream'])->with([
    [429, RateLimitException::class],
    [500, ServerException::class],
    [503, ServerException::class],
]);

test('response body read failures preserve client error status', function (string $requestMethod, string $contentType) {
    $failure = new RuntimeException('Connection closed while reading the error body.');
    $response = new Response(401, ['Content-Type' => $contentType, 'X-Request-Id' => 'req_body_failure'], new PumpStream(fn (int $length): never => throw $failure));

    $this->client
        ->shouldReceive($requestMethod === 'requestStream' ? 'sendAsyncRequest' : 'sendRequest')
        ->once()
        ->andReturn($response);

    expect(fn () => $this->http->{$requestMethod}(Payload::list('models')))
        ->toThrow(function (ErrorException $exception) use ($response, $failure) {
            expect($exception->getStatusCode())->toBe(401)
                ->and($exception->response)->toBe($response)
                ->and($exception->response->getHeaderLine('X-Request-Id'))->toBe('req_body_failure')
                ->and($exception->getPrevious())->toBe($failure);
        });
})->with(['requestObject', 'requestStringOrObject', 'requestContent', 'requestStream'])->with(['application/json', 'text/plain']);

test('response body read failures preserve Guzzle client error status', function (string $requestMethod) {
    $failure = new RuntimeException('Connection closed while reading the error body.');
    $response = new Response(403, ['Content-Type' => 'application/json'], new PumpStream(fn (int $length): never => throw $failure));

    $this->client
        ->shouldReceive($requestMethod === 'requestStream' ? 'sendAsyncRequest' : 'sendRequest')
        ->once()
        ->andThrow(new ClientException('Forbidden', new Psr7Request('GET', 'https://api.openai.com/v1/models'), $response));

    expect(fn () => $this->http->{$requestMethod}(Payload::list('models')))
        ->toThrow(function (ErrorException $exception) use ($response, $failure) {
            expect($exception->getStatusCode())->toBe(403)
                ->and($exception->response)->toBe($response)
                ->and($exception->getPrevious())->toBe($failure);
        });
})->with(['requestObject', 'requestStringOrObject', 'requestContent', 'requestStream']);

test('response body reads rewind seekable streams', function (string $requestMethod) {
    $body = Utils::streamFor('["complete"]');
    $body->read(5);

    $this->client->shouldReceive('sendRequest')->once()->andReturn(new Response(200, ['Content-Type' => 'application/json'], $body));

    $result = $this->http->{$requestMethod}(Payload::list('models'));

    expect(is_string($result) ? $result : $result->data())
        ->toBe($requestMethod === 'requestContent' ? '["complete"]' : ['complete']);
})->with(['requestObject', 'requestStringOrObject', 'requestContent']);

test('response body reads preserve empty and binary file downloads', function (string $contents) {
    $this->client->shouldReceive('sendRequest')->once()->andReturn(new Response(200, [], $contents));

    expect((new Client($this->http, nullDispatcher()))->files()->download('file_body_read'))->toBe($contents);
})->with(['', "\x00\xff\x80\r\n"]);

test('response body reads preserve empty text responses', function () {
    $this->client->shouldReceive('sendRequest')->once()->andReturn(new Response(200, ['Content-Type' => 'text/plain'], ''));

    expect($this->http->requestStringOrObject(Payload::list('models'))->data())->toBe('');
});

test('response body reads leave successful streams unread', function () {
    $body = new PumpStream(function (int $length): never {
        Assert::fail('A successful stream must remain unread until the caller consumes it.');
    });
    $response = new Response(200, ['Content-Type' => 'text/event-stream'], $body);

    $this->client->shouldReceive('sendAsyncRequest')->once()->andReturn($response);

    expect($this->http->requestStream(Payload::list('models')))->toBe($response);
});
