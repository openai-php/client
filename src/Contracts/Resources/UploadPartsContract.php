<?php

declare(strict_types=1);

namespace OpenAI\Contracts\Resources;

use OpenAI\Responses\Uploads\Parts\UploadPartResponse;

interface UploadPartsContract
{
    /**
     * Add a part of at most 64 MB to an upload.
     *
     * @see https://developers.openai.com/api/reference/resources/uploads/subresources/parts/methods/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(string $uploadId, array $parameters): UploadPartResponse;
}
