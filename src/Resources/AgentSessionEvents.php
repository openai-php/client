<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\Resources\AgentSessionEventsContract;
use OpenAI\Responses\Agents\Sessions\AgentSessionStreamedResponse;
use OpenAI\Responses\StreamResponse;
use OpenAI\ValueObjects\Transporter\Payload;

final class AgentSessionEvents extends Resource implements AgentSessionEventsContract
{
    /**
     * Send input events to an agent session, such as a user message, a function call result or a cancellation.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/sessions/subresources/events/methods/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(string $sessionId, array $parameters): void
    {
        $payload = Payload::create("agents/sessions/$sessionId/events", $parameters)->withHeader('OpenAI-Beta', 'agents=v1');

        $this->handled($payload, $this->transporter->requestContent($payload, requireSuccess: true));
    }

    /**
     * Stream the live events of an agent session.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/sessions/subresources/events/methods/stream
     *
     * @param  array<string, mixed>  $parameters
     * @return StreamResponse<AgentSessionStreamedResponse>
     */
    public function stream(string $sessionId, array $parameters = []): StreamResponse
    {
        $payload = Payload::list("agents/sessions/$sessionId/events", $parameters)->withHeader('OpenAI-Beta', 'agents=v1');

        $response = $this->transporter->requestStream($payload);

        return $this->handled($payload, new StreamResponse(AgentSessionStreamedResponse::class, $response));
    }
}
