<?php

namespace OpenAI\Contracts\Resources;

use OpenAI\Responses\ContentProvenanceChecks\CreateResponse;

interface ContentProvenanceChecksContract
{
    /**
     * Check whether an image, audio or PDF file contains known OpenAI provenance signals.
     *
     * @see https://developers.openai.com/api/reference/resources/content_provenance_checks/methods/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(array $parameters): CreateResponse;
}
