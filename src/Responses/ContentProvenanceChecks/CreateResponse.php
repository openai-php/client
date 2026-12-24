<?php

declare(strict_types=1);

namespace OpenAI\Responses\ContentProvenanceChecks;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Concerns\HasMetaInformation;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type C2paResultType from CreateResponseC2paResult
 * @phpstan-import-type SynthIdResultType from CreateResponseSynthIdResult
 *
 * @phpstan-type ContentProvenanceCheckType array{object: string, created_at: int, results: array<int, C2paResultType|SynthIdResultType>}
 *
 * @implements ResponseContract<ContentProvenanceCheckType>
 */
final class CreateResponse implements ResponseContract, ResponseHasMetaInformationContract
{
    /** @use ArrayAccessible<ContentProvenanceCheckType> */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    /**
     * @param  array<int, CreateResponseC2paResult|CreateResponseSynthIdResult>  $results
     */
    private function __construct(
        public readonly string $object,
        public readonly int $createdAt,
        public readonly array $results,
        private readonly MetaInformation $meta,
    ) {}

    /**
     * @param  ContentProvenanceCheckType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        $results = array_map(
            fn (array $result): CreateResponseC2paResult|CreateResponseSynthIdResult => match ($result['type']) {
                'c2pa' => CreateResponseC2paResult::from($result),
                'synthid' => CreateResponseSynthIdResult::from($result),
            },
            $attributes['results'],
        );

        return new self(
            object: $attributes['object'],
            createdAt: $attributes['created_at'],
            results: $results,
            meta: $meta,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'object' => $this->object,
            'created_at' => $this->createdAt,
            'results' => array_map(
                fn (CreateResponseC2paResult|CreateResponseSynthIdResult $result): array => $result->toArray(),
                $this->results,
            ),
        ];
    }
}
