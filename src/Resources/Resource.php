<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\DispatcherContract;
use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Contracts\ResponseStreamContract;
use OpenAI\Contracts\TransporterContract;
use OpenAI\Events\RequestHandled;
use OpenAI\Events\StreamOpened;
use OpenAI\ValueObjects\Transporter\Payload;

abstract class Resource
{
    /**
     * Creates a resource instance with the given transporter and event dispatcher.
     */
    public function __construct(
        protected readonly TransporterContract $transporter,
        protected readonly DispatcherContract $events,
    ) {
        // ..
    }

    /**
     * Dispatches the given event.
     */
    public function event(object $event): void
    {
        $this->events->dispatch($event);
    }

    /**
     * Dispatches a "request handled" event for the given payload and returns the response untouched.
     *
     * Streamed requests do not go through here, their response is not complete when the method returns. See `opened()`.
     *
     * @template TResponse of ResponseContract<*>|string
     *
     * @param  TResponse  $response
     * @return TResponse
     */
    protected function handled(Payload $payload, ResponseContract|string $response): ResponseContract|string
    {
        $this->event(new RequestHandled($payload, $response));

        return $response;
    }

    /**
     * Dispatches a "stream opened" event for the given payload and returns the stream untouched.
     *
     * The event gets the meta information of the stream and not the stream itself, so that a listener can not read it ahead of the caller.
     *
     * @template TStream of ResponseStreamContract<*>&ResponseHasMetaInformationContract
     *
     * @param  TStream  $stream
     * @return TStream
     */
    protected function opened(Payload $payload, ResponseStreamContract&ResponseHasMetaInformationContract $stream): ResponseStreamContract&ResponseHasMetaInformationContract
    {
        $this->event(new StreamOpened($payload, $stream->meta()));

        return $stream;
    }
}
