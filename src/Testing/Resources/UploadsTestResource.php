<?php

namespace OpenAI\Testing\Resources;

use OpenAI\Contracts\Resources\UploadPartsContract;
use OpenAI\Contracts\Resources\UploadsContract;
use OpenAI\Resources\Uploads;
use OpenAI\Responses\Uploads\UploadResponse;
use OpenAI\Testing\Resources\Concerns\Testable;

final class UploadsTestResource implements UploadsContract
{
    use Testable;

    public function resource(): string
    {
        return Uploads::class;
    }

    public function create(array $parameters): UploadResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function complete(string $id, array $parameters): UploadResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function cancel(string $id): UploadResponse
    {
        return $this->record(__FUNCTION__, func_get_args());
    }

    public function parts(): UploadPartsContract
    {
        return new UploadPartsTestResource($this->fake);
    }
}
