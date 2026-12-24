<?php

declare(strict_types=1);

namespace OpenAI\Contracts\Resources;

use OpenAI\Responses\Uploads\UploadResponse;

interface UploadsContract
{
    /**
     * Create an upload that accepts the parts of a large file.
     *
     * @see https://developers.openai.com/api/reference/resources/uploads/methods/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(array $parameters): UploadResponse;

    /**
     * Join the parts into a file, in the order of the given part IDs.
     *
     * @see https://developers.openai.com/api/reference/resources/uploads/methods/complete
     *
     * @param  array<string, mixed>  $parameters
     */
    public function complete(string $id, array $parameters): UploadResponse;

    /**
     * Cancel an upload. It accepts no parts afterwards.
     *
     * @see https://developers.openai.com/api/reference/resources/uploads/methods/cancel
     */
    public function cancel(string $id): UploadResponse;

    /**
     * Add the parts of an upload.
     *
     * @see https://developers.openai.com/api/reference/resources/uploads/subresources/parts
     */
    public function parts(): UploadPartsContract;
}
