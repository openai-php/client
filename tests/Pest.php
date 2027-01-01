<?php

use OpenAI\Client;
use OpenAI\Contracts\DispatcherContract;
use OpenAI\Contracts\TransporterContract;
use OpenAI\Events\Dispatcher;
use OpenAI\Events\NullEventDispatcher;
use OpenAI\Events\RequestHandled;
use OpenAI\Events\StreamOpened;
use OpenAI\ValueObjects\ApiKey;
use OpenAI\ValueObjects\Transporter\AdaptableResponse;
use OpenAI\ValueObjects\Transporter\BaseUri;
use OpenAI\ValueObjects\Transporter\Headers;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\QueryParams;
use OpenAI\ValueObjects\Transporter\Response;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Message\ResponseInterface;

function mockClient(string $method, string $resource, array $params, Response|AdaptableResponse|ResponseInterface|string $response, $methodName = 'requestObject', bool $validateParams = true): Client
{
    $transporter = Mockery::mock(TransporterContract::class);

    $sent = new stdClass;
    $sent->payload = null;

    $transporter
        ->shouldReceive('addHeader')
        ->zeroOrMoreTimes()
        ->andReturnSelf();

    $transporter
        ->shouldReceive($methodName)
        ->once()
        ->withArgs(function (Payload $payload) use ($validateParams, $method, $resource, $params, $sent): bool {
            $sent->payload = $payload;

            $baseUri = BaseUri::from('api.openai.com/v1');
            $headers = Headers::withAuthorization(ApiKey::from('foo'));
            $queryParams = QueryParams::create();

            $request = $payload->toRequest($baseUri, $headers, $queryParams);

            if ($validateParams) {
                if (in_array($method, ['GET', 'DELETE'], true)) {
                    parse_str($request->getUri()->getQuery(), $query);
                    parse_str(http_build_query($params), $expectedQuery);

                    if ($query !== $expectedQuery) {
                        return false;
                    }
                } else {
                    if ($request->getBody()->getContents() !== json_encode($params)) {
                        return false;
                    }
                }
            }

            return $request->getMethod() === $method
                && $request->getUri()->getPath() === "/v1/$resource";
        })->andReturn($response);

    $dispatcher = Mockery::mock(DispatcherContract::class);

    // A streamed request dispatches a "stream opened" event, every other request a "request handled" event.
    $dispatcher
        ->shouldReceive('dispatch')
        ->once()
        ->withArgs(fn (object $event): bool => $methodName === 'requestStream'
            ? $event instanceof StreamOpened && $event->payload === $sent->payload
            : $event instanceof RequestHandled && $event->payload === $sent->payload && $event->response !== null);

    return new Client($transporter, $dispatcher);
}

function mockContentClient(string $method, string $resource, array $params, string $response, bool $validateParams = true)
{
    return mockClient($method, $resource, $params, $response, 'requestContent', $validateParams);
}

function mockStreamClient(string $method, string $resource, array $params, ResponseInterface $response, bool $validateParams = true)
{
    return mockClient($method, $resource, $params, $response, 'requestStream', $validateParams);
}

function nullDispatcher(): DispatcherContract
{
    return new Dispatcher(new NullEventDispatcher);
}

/**
 * A PSR-14 event dispatcher that keeps the events it receives in `$events`.
 */
function recordingDispatcher(): EventDispatcherInterface
{
    return new class implements EventDispatcherInterface
    {
        /** @var array<int, object> */
        public array $events = [];

        public function dispatch(object $event): object
        {
            $this->events[] = $event;

            return $event;
        }
    };
}
