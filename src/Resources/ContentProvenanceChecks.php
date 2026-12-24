<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\Resources\ContentProvenanceChecksContract;
use OpenAI\Responses\ContentProvenanceChecks\CreateResponse;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\Response;

/**
 * @phpstan-import-type ContentProvenanceCheckType from CreateResponse
 */
final class ContentProvenanceChecks extends Resource implements ContentProvenanceChecksContract
{
    /**
     * Check whether an image, audio or PDF file contains known OpenAI provenance signals.
     *
     * @see https://developers.openai.com/api/reference/resources/content_provenance_checks/methods/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(array $parameters): CreateResponse
    {
        $payload = Payload::upload('content_provenance_checks', $parameters);

        /** @var Response<ContentProvenanceCheckType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, CreateResponse::from($response->data(), $response->meta()));
    }
}
