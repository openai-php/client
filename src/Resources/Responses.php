<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\Resources\ResponsesContract;
use OpenAI\Responses\Responses\CompactedResponse;
use OpenAI\Responses\Responses\CreateResponse;
use OpenAI\Responses\Responses\CreateStreamedResponse;
use OpenAI\Responses\Responses\DeleteResponse;
use OpenAI\Responses\Responses\ListInputItems;
use OpenAI\Responses\Responses\RetrieveResponse;
use OpenAI\Responses\StreamResponse;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\Response;

/**
 * @phpstan-import-type CreateResponseType from CreateResponse
 * @phpstan-import-type RetrieveResponseType from RetrieveResponse
 * @phpstan-import-type ListInputItemsType from ListInputItems
 * @phpstan-import-type CompactedResponseType from CompactedResponse
 */
final class Responses extends Resource implements ResponsesContract
{
    use Concerns\Streamable;

    /**
     * Creates a model response. Provide text or image inputs to generate text or JSON outputs.
     * Have the model call your own custom code or use built-in tools like web search or file search
     * to use your own data as input for the model's response.
     *
     * @see https://platform.openai.com/docs/api-reference/responses/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(array $parameters): CreateResponse
    {
        $this->ensureNotStreamed($parameters);

        $payload = Payload::create('responses', $parameters);

        /** @var Response<CreateResponseType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, CreateResponse::from($response->data(), $response->meta()));
    }

    /**
     * When you create a Response with stream set to true,
     * the server will emit server-sent events to the client as the Response is generated.
     *
     * @see https://platform.openai.com/docs/api-reference/responses-streaming
     *
     * @param  array<string, mixed>  $parameters
     * @return StreamResponse<CreateStreamedResponse>
     */
    public function createStreamed(array $parameters): StreamResponse
    {
        $parameters = $this->setStreamParameter($parameters);

        $payload = Payload::create('responses', $parameters);

        $response = $this->transporter->requestStream($payload);

        return $this->handled($payload, new StreamResponse(CreateStreamedResponse::class, $response));
    }

    /**
     * Retrieves a model response with the given ID.
     *
     * @see https://platform.openai.com/docs/api-reference/responses/get
     *
     * @param  array<string, mixed>  $parameters
     */
    public function retrieve(string $id, array $parameters = []): RetrieveResponse
    {
        $this->ensureNotStreamed($parameters, fallbackFunction: 'retrieveStreamed', streamValues: [true, 'true']);

        $payload = Payload::retrieve('responses', $id, parameters: $parameters);

        /** @var Response<RetrieveResponseType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, RetrieveResponse::from($response->data(), $response->meta()));
    }

    /**
     * When you retrieve a Response with stream set to true,
     * the server will emit server-sent events to the client as the Response is resumed.
     *
     * @see https://platform.openai.com/docs/api-reference/responses-streaming
     *
     * @param  array<string, mixed>  $parameters
     * @return StreamResponse<CreateStreamedResponse>
     */
    public function retrieveStreamed(string $id, array $parameters = []): StreamResponse
    {
        $parameters = $this->setStreamParameter($parameters, 'true'); // Ensure the parameter is a string for retrieval

        $payload = Payload::retrieve('responses', $id, parameters: $parameters);

        $response = $this->transporter->requestStream($payload);

        return $this->handled($payload, new StreamResponse(CreateStreamedResponse::class, $response));
    }

    /**
     * Cancels a model response with the given ID. Must be marked as 'background' to be cancellable.
     *
     * @see https://platform.openai.com/docs/api-reference/responses/cancel
     */
    public function cancel(string $id): RetrieveResponse
    {
        $payload = Payload::cancel('responses', $id);

        /** @var Response<RetrieveResponseType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, RetrieveResponse::from($response->data(), $response->meta()));
    }

    /**
     * Deletes a model response with the given ID.
     *
     * @see https://platform.openai.com/docs/api-reference/responses/delete
     */
    public function delete(string $id): DeleteResponse
    {
        $payload = Payload::delete('responses', $id);

        /** @var Response<array{id: string, object: string, deleted: bool}> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, DeleteResponse::from($response->data(), $response->meta()));
    }

    /**
     * Compacts a conversation into the user messages and one encrypted compaction item,
     * to send as the input of the next request instead of the whole history.
     *
     * @see https://developers.openai.com/api/reference/resources/responses/methods/compact
     *
     * @param  array<string, mixed>  $parameters
     */
    public function compact(array $parameters): CompactedResponse
    {
        $payload = Payload::create('responses/compact', $parameters);

        /** @var Response<CompactedResponseType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, CompactedResponse::from($response->data(), $response->meta()));
    }

    /**
     * Lists input items for a response with the given ID.
     *
     * @see https://platform.openai.com/docs/api-reference/responses/input-items
     *
     * @param  array<string, mixed>  $parameters
     */
    public function list(string $id, array $parameters = []): ListInputItems
    {
        $payload = Payload::list('responses/'.$id.'/input_items', $parameters);

        /** @var Response<ListInputItemsType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, ListInputItems::from($response->data(), $response->meta()));
    }

    /**
     * Count the input tokens of a request before sending it.
     */
    public function inputTokens(): ResponsesInputTokens
    {
        return new ResponsesInputTokens($this->transporter, $this->events);
    }

    /**
     * Manage conversations to store and retrieve conversation state across Response API calls.
     */
    public function conversations(): Conversations
    {
        return new Conversations($this->transporter, $this->events);
    }
}
