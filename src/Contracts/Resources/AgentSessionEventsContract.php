<?php

declare(strict_types=1);

namespace OpenAI\Contracts\Resources;

use OpenAI\Responses\Agents\Sessions\AgentSessionStreamedResponse;
use OpenAI\Responses\StreamResponse;

interface AgentSessionEventsContract
{
    /**
     * Send input events to an agent session, such as a user message, a function call result or a cancellation.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/sessions/subresources/events/methods/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(string $sessionId, array $parameters): void;

    /**
     * Stream the live events of an agent session.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/sessions/subresources/events/methods/stream
     *
     * @param  array<string, mixed>  $parameters
     * @return StreamResponse<AgentSessionStreamedResponse>
     */
    public function stream(string $sessionId, array $parameters = []): StreamResponse;
}
