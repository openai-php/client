<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\Resources\UploadPartsContract;
use OpenAI\Responses\Uploads\Parts\UploadPartResponse;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\Response;

/**
 * @phpstan-import-type UploadPartType from UploadPartResponse
 */
final class UploadParts extends Resource implements UploadPartsContract
{
    /**
     * Add a part of at most 64 MB to an upload.
     *
     * @see https://developers.openai.com/api/reference/resources/uploads/subresources/parts/methods/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(string $uploadId, array $parameters): UploadPartResponse
    {
        $payload = Payload::upload("uploads/$uploadId/parts", $parameters);

        /** @var Response<UploadPartType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, UploadPartResponse::from($response->data(), $response->meta()));
    }
}
