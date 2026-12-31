<?php

declare(strict_types=1);

namespace OpenAI\Events;

use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\ValueObjects\Transporter\Payload;

/**
 * Dispatched after a streamed request to the API has been accepted and its stream is open, before any of it has been read.
 */
final readonly class StreamOpened
{
    /**
     * @param  Payload  $payload  The payload that has been sent to the API.
     * @param  MetaInformation  $meta  The meta information of the response headers, such as the request ID and the rate limits.
     */
    public function __construct(
        public Payload $payload,
        public MetaInformation $meta,
    ) {
        // ..
    }
}
