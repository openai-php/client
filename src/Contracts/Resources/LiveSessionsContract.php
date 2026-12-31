<?php

declare(strict_types=1);

namespace OpenAI\Contracts\Resources;

use OpenAI\Responses\Live\Sessions\CreateResponse;

interface LiveSessionsContract
{
    /**
     * Create a Live WebRTC session or place an outbound SIP call.
     *
     * @see https://developers.openai.com/api/reference/resources/live/methods/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(array $parameters): CreateResponse;

    /**
     * End a SIP call using its Live session ID.
     *
     * @see https://developers.openai.com/api/reference/resources/live/subresources/sessions/methods/hangup
     */
    public function hangup(string $sessionId): void;

    /**
     * Accept an incoming SIP call. The session needs the type `live` and a model.
     *
     * @see https://developers.openai.com/api/reference/resources/live/subresources/sessions/methods/accept
     *
     * @param  array<string, mixed>  $parameters
     */
    public function accept(string $sessionId, array $parameters): void;

    /**
     * Transfer a SIP call to another destination.
     *
     * @see https://developers.openai.com/api/reference/resources/live/subresources/sessions/methods/refer
     *
     * @param  array<string, mixed>  $parameters
     */
    public function refer(string $sessionId, array $parameters): void;

    /**
     * Reject an incoming SIP call with a SIP status code from 300 to 699.
     *
     * @see https://developers.openai.com/api/reference/resources/live/subresources/sessions/methods/reject
     *
     * @param  array<string, mixed>  $parameters
     */
    public function reject(string $sessionId, array $parameters): void;
}
