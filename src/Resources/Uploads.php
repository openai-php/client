<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\Resources\UploadPartsContract;
use OpenAI\Contracts\Resources\UploadsContract;
use OpenAI\Responses\Uploads\UploadResponse;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\Response;

/**
 * @phpstan-import-type UploadType from UploadResponse
 */
final class Uploads extends Resource implements UploadsContract
{
    /**
     * Create an upload that accepts the parts of a large file.
     *
     * @see https://developers.openai.com/api/reference/resources/uploads/methods/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(array $parameters): UploadResponse
    {
        $payload = Payload::create('uploads', $parameters);

        /** @var Response<UploadType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, UploadResponse::from($response->data(), $response->meta()));
    }

    /**
     * Join the parts into a file, in the order of the given part IDs.
     *
     * @see https://developers.openai.com/api/reference/resources/uploads/methods/complete
     *
     * @param  array<string, mixed>  $parameters
     */
    public function complete(string $id, array $parameters): UploadResponse
    {
        $payload = Payload::create("uploads/$id/complete", $parameters);

        /** @var Response<UploadType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, UploadResponse::from($response->data(), $response->meta()));
    }

    /**
     * Cancel an upload. It accepts no parts afterwards.
     *
     * @see https://developers.openai.com/api/reference/resources/uploads/methods/cancel
     */
    public function cancel(string $id): UploadResponse
    {
        $payload = Payload::cancel('uploads', $id);

        /** @var Response<UploadType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, UploadResponse::from($response->data(), $response->meta()));
    }

    /**
     * Add the parts of an upload.
     *
     * @see https://developers.openai.com/api/reference/resources/uploads/subresources/parts
     */
    public function parts(): UploadPartsContract
    {
        return new UploadParts($this->transporter, $this->events);
    }
}
