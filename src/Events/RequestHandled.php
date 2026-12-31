<?php

declare(strict_types=1);

namespace OpenAI\Events;

use OpenAI\Contracts\ResponseContract;
use OpenAI\ValueObjects\Transporter\Payload;

/**
 * Dispatched after a request to the API has been handled successfully. Streamed requests dispatch a StreamOpened event instead.
 */
final readonly class RequestHandled
{
    /**
     * @param  Payload  $payload  The payload that has been sent to the API.
     * @param  ResponseContract<*>|string  $response  The response returned to the caller.
     */
    public function __construct(
        public Payload $payload,
        public ResponseContract|string $response,
    ) {
        // ..
    }
}
