<?php

namespace OpenAI\Testing\Resources;

use OpenAI\Contracts\Resources\ContentProvenanceChecksContract;
use OpenAI\Resources\ContentProvenanceChecks;
use OpenAI\Responses\ContentProvenanceChecks\CreateResponse;
use OpenAI\Testing\Resources\Concerns\Testable;

final class ContentProvenanceChecksTestResource implements ContentProvenanceChecksContract
{
    use Testable;

    public function resource(): string
    {
        return ContentProvenanceChecks::class;
    }

    public function create(array $parameters): CreateResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }
}
