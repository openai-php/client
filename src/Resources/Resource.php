<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\DispatcherContract;
use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseStreamContract;
use OpenAI\Contracts\TransporterContract;
use OpenAI\Events\RequestHandled;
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
     * @template TResponse of ResponseContract<*>|ResponseStreamContract<*>|string
     *
     * @param  TResponse  $response
     * @return TResponse
     */
    protected function handled(Payload $payload, ResponseContract|ResponseStreamContract|string $response): ResponseContract|ResponseStreamContract|string
    {
        $this->event(new RequestHandled($payload, $response));

        return $response;
    }
}
