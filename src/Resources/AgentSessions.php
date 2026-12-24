<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\Resources\AgentSessionEventsContract;
use OpenAI\Contracts\Resources\AgentSessionsContract;
use OpenAI\Responses\Agents\Sessions\AgentSessionDeleteResponse;
use OpenAI\Responses\Agents\Sessions\AgentSessionListResponse;
use OpenAI\Responses\Agents\Sessions\AgentSessionResponse;
use OpenAI\Responses\Agents\Sessions\AgentSessionStreamedResponse;
use OpenAI\Responses\StreamResponse;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\Response;

/**
 * @phpstan-import-type AgentSessionType from AgentSessionResponse
 * @phpstan-import-type AgentSessionListType from AgentSessionListResponse
 * @phpstan-import-type AgentSessionDeleteType from AgentSessionDeleteResponse
 */
final class AgentSessions extends Resource implements AgentSessionsContract
{
    use Concerns\Streamable;

    /**
     * Create an agent session.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/sessions/methods/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(array $parameters): AgentSessionResponse
    {
        $this->ensureNotStreamed($parameters);

        $payload = Payload::create('agents/sessions', $parameters)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentSessionType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentSessionResponse::from($response->data(), $response->meta()));
    }

    /**
     * Create an agent session and stream its events as they happen.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/sessions/methods/create
     *
     * @param  array<string, mixed>  $parameters
     * @return StreamResponse<AgentSessionStreamedResponse>
     */
    public function createStreamed(array $parameters): StreamResponse
    {
        $parameters = $this->setStreamParameter($parameters);

        $payload = Payload::create('agents/sessions', $parameters)->withHeader('OpenAI-Beta', 'agents=v1');

        $response = $this->transporter->requestStream($payload);

        return $this->handled($payload, new StreamResponse(AgentSessionStreamedResponse::class, $response));
    }

    /**
     * List the agent sessions in the current project.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/sessions/methods/list
     *
     * @param  array<string, mixed>  $parameters
     */
    public function list(array $parameters = []): AgentSessionListResponse
    {
        $payload = Payload::list('agents/sessions', $parameters)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentSessionListType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentSessionListResponse::from($response->data(), $response->meta()));
    }

    /**
     * Retrieve an agent session by its ID.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/sessions/methods/retrieve
     */
    public function retrieve(string $id): AgentSessionResponse
    {
        $payload = Payload::retrieve('agents/sessions', $id)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentSessionType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentSessionResponse::from($response->data(), $response->meta()));
    }

    /**
     * Update an agent session.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/sessions/methods/update
     *
     * @param  array<string, mixed>  $parameters
     */
    public function update(string $id, array $parameters): AgentSessionResponse
    {
        $payload = Payload::modify('agents/sessions', $id, $parameters)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentSessionType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentSessionResponse::from($response->data(), $response->meta()));
    }

    /**
     * Delete an agent session by its ID.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/sessions/methods/delete
     */
    public function delete(string $id): AgentSessionDeleteResponse
    {
        $payload = Payload::delete('agents/sessions', $id)->withHeader('OpenAI-Beta', 'agents=v1');

        /** @var Response<AgentSessionDeleteType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, AgentSessionDeleteResponse::from($response->data(), $response->meta()));
    }

    /**
     * Send input events to an agent session.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/sessions/subresources/events
     */
    public function events(): AgentSessionEventsContract
    {
        return new AgentSessionEvents($this->transporter, $this->events);
    }
}
