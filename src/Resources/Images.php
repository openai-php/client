<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\Resources\ImagesContract;
use OpenAI\Responses\Images\CreateResponse;
use OpenAI\Responses\Images\CreateStreamedResponse;
use OpenAI\Responses\Images\EditResponse;
use OpenAI\Responses\Images\EditStreamedResponse;
use OpenAI\Responses\Images\VariationResponse;
use OpenAI\Responses\StreamResponse;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\Response;

final class Images extends Resource implements ImagesContract
{
    use Concerns\Streamable;

    /**
     * Creates an image given a prompt.
     *
     * @see https://platform.openai.com/docs/api-reference/images/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(array $parameters): CreateResponse
    {
        $this->ensureNotStreamed($parameters);

        $payload = Payload::create('images/generations', $parameters);

        /** @var Response<array{created: int, data: array<int, array{url?: string, b64_json?: string, revised_prompt?: string}>, usage?: array{total_tokens: int, input_tokens: int, output_tokens: int, input_tokens_details: array{text_tokens: int, image_tokens: int}}}> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, CreateResponse::from($response->data(), $response->meta()));
    }

    /**
     * Creates a streamed image given a prompt.
     *
     * @see https://platform.openai.com/docs/api-reference/images/create
     *
     * @param  array<string, mixed>  $parameters
     * @return StreamResponse<CreateStreamedResponse>
     */
    public function createStreamed(array $parameters): StreamResponse
    {
        $parameters = $this->setStreamParameter($parameters);

        $payload = Payload::create('images/generations', $parameters);

        $response = $this->transporter->requestStream($payload);

        return $this->handled($payload, new StreamResponse(CreateStreamedResponse::class, $response));
    }

    /**
     * Creates an edited or extended image given an original image and a prompt.
     *
     * @see https://platform.openai.com/docs/api-reference/images/create-edit
     *
     * @param  array<string, mixed>  $parameters
     */
    public function edit(array $parameters): EditResponse
    {
        $payload = Payload::upload('images/edits', $parameters);

        /** @var Response<array{created: int, data: array<int, array{url?: string, b64_json?: string}>, usage?: array{total_tokens: int, input_tokens: int, output_tokens: int, input_tokens_details: array{text_tokens: int, image_tokens: int}}}> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, EditResponse::from($response->data(), $response->meta()));
    }

    /**
     * Creates a streamed image edit given a prompt.
     *
     * @see https://platform.openai.com/docs/api-reference/images/create
     *
     * @param  array<string, mixed>  $parameters
     * @return StreamResponse<EditStreamedResponse>
     */
    public function editStreamed(array $parameters): StreamResponse
    {
        $parameters = $this->setStreamParameter($parameters, 'true'); // Ensure the parameter is a string for upload

        $payload = Payload::upload('images/edits', $parameters);
        $response = $this->transporter->requestStream($payload);

        return $this->handled($payload, new StreamResponse(EditStreamedResponse::class, $response));
    }

    /**
     * Creates a variation of a given image.
     *
     * @see https://platform.openai.com/docs/api-reference/images/create-variation
     *
     * @param  array<string, mixed>  $parameters
     */
    public function variation(array $parameters): VariationResponse
    {
        $payload = Payload::upload('images/variations', $parameters);

        /** @var Response<array{created: int, data: array<int, array{url?: string, b64_json?: string}>, usage?: array{total_tokens: int, input_tokens: int, output_tokens: int, input_tokens_details: array{text_tokens: int, image_tokens: int}}}> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, VariationResponse::from($response->data(), $response->meta()));
    }
}
