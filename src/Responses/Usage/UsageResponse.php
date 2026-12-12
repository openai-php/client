<?php

declare(strict_types=1);

namespace OpenAI\Responses\Usage;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Concerns\HasMetaInformation;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type UsageResponseBucketType from UsageResponseBucket
 *
 * @phpstan-type UsageResponseType array{object: string, data: list<UsageResponseBucketType>, has_more: bool, next_page: string|null}
 *
 * @template-covariant TResult of UsageAudioSpeechesResult|UsageAudioTranscriptionsResult|UsageCodeInterpreterSessionsResult|UsageCompletionsResult|UsageCostsResult|UsageDecisionsResult|UsageEmbeddingsResult|UsageFileSearchCallsResult|UsageImagesResult|UsageModerationsResult|UsageVectorStoresResult|UsageWebSearchCallsResult
 *
 * @implements ResponseContract<UsageResponseType>
 */
final class UsageResponse implements ResponseContract, ResponseHasMetaInformationContract
{
    /** @use ArrayAccessible<UsageResponseType> */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    /**
     * @param  list<UsageResponseBucket<TResult>>  $data
     */
    private function __construct(
        public readonly string $object,
        public readonly array $data,
        public readonly bool $hasMore,
        public readonly ?string $nextPage,
        private readonly MetaInformation $meta,
    ) {}

    /**
     * @param  UsageResponseType  $attributes
     * @return self<UsageAudioSpeechesResult|UsageAudioTranscriptionsResult|UsageCodeInterpreterSessionsResult|UsageCompletionsResult|UsageCostsResult|UsageDecisionsResult|UsageEmbeddingsResult|UsageFileSearchCallsResult|UsageImagesResult|UsageModerationsResult|UsageVectorStoresResult|UsageWebSearchCallsResult>
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            object: $attributes['object'],
            data: array_map(static fn (array $bucket): UsageResponseBucket => UsageResponseBucket::from($bucket), $attributes['data']),
            hasMore: $attributes['has_more'],
            nextPage: $attributes['next_page'],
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
            'data' => array_map(static fn (UsageResponseBucket $bucket): array => $bucket->toArray(), $this->data),
            'has_more' => $this->hasMore,
            'next_page' => $this->nextPage,
        ];
    }
}
