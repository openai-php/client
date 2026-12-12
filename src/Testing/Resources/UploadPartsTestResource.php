<?php

namespace OpenAI\Testing\Resources;

use OpenAI\Contracts\Resources\UploadPartsContract;
use OpenAI\Resources\UploadParts;
use OpenAI\Responses\Uploads\Parts\UploadPartResponse;
use OpenAI\Testing\Resources\Concerns\Testable;

final class UploadPartsTestResource implements UploadPartsContract
{
    use Testable;

    public function resource(): string
    {
        return UploadParts::class;
    }

    public function create(string $uploadId, array $parameters): UploadPartResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }
}
