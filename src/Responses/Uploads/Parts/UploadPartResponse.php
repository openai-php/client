<?php

declare(strict_types=1);

namespace OpenAI\Responses\Uploads\Parts;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Concerns\HasMetaInformation;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type UploadPartType array{id: string, object: string, created_at: int, upload_id: string}
 *
 * @implements ResponseContract<UploadPartType>
 */
final readonly class UploadPartResponse implements ResponseContract, ResponseHasMetaInformationContract
{
    /** @use ArrayAccessible<UploadPartType> */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    private function __construct(
        public string $id,
        public string $object,
        public int $createdAt,
        public string $uploadId,
        private MetaInformation $meta,
    ) {}

    /**
     * @param  UploadPartType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            id: $attributes['id'],
            object: $attributes['object'],
            createdAt: $attributes['created_at'],
            uploadId: $attributes['upload_id'],
            meta: $meta,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'object' => $this->object,
            'created_at' => $this->createdAt,
            'upload_id' => $this->uploadId,
        ];
    }
}
