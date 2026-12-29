<?php

declare(strict_types=1);

namespace OpenAI\Responses\Usage;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-import-type UsageAudioSpeechesResultType from UsageAudioSpeechesResult
 * @phpstan-import-type UsageAudioTranscriptionsResultType from UsageAudioTranscriptionsResult
 * @phpstan-import-type UsageCodeInterpreterSessionsResultType from UsageCodeInterpreterSessionsResult
 * @phpstan-import-type UsageCompletionsResultType from UsageCompletionsResult
 * @phpstan-import-type UsageCostsResultType from UsageCostsResult
 * @phpstan-import-type UsageDecisionsResultType from UsageDecisionsResult
 * @phpstan-import-type UsageEmbeddingsResultType from UsageEmbeddingsResult
 * @phpstan-import-type UsageFileSearchCallsResultType from UsageFileSearchCallsResult
 * @phpstan-import-type UsageImagesResultType from UsageImagesResult
 * @phpstan-import-type UsageModerationsResultType from UsageModerationsResult
 * @phpstan-import-type UsageVectorStoresResultType from UsageVectorStoresResult
 * @phpstan-import-type UsageWebSearchCallsResultType from UsageWebSearchCallsResult
 *
 * @phpstan-type UsageResponseBucketType array{object: string, start_time: int, end_time: int, start_time_iso?: string|null, end_time_iso?: string|null, results: list<UsageAudioSpeechesResultType|UsageAudioTranscriptionsResultType|UsageCodeInterpreterSessionsResultType|UsageCompletionsResultType|UsageCostsResultType|UsageDecisionsResultType|UsageEmbeddingsResultType|UsageFileSearchCallsResultType|UsageImagesResultType|UsageModerationsResultType|UsageVectorStoresResultType|UsageWebSearchCallsResultType>}
 *
 * @template-covariant TResult of UsageAudioSpeechesResult|UsageAudioTranscriptionsResult|UsageCodeInterpreterSessionsResult|UsageCompletionsResult|UsageCostsResult|UsageDecisionsResult|UsageEmbeddingsResult|UsageFileSearchCallsResult|UsageImagesResult|UsageModerationsResult|UsageVectorStoresResult|UsageWebSearchCallsResult
 *
 * @implements ResponseContract<UsageResponseBucketType>
 */
final class UsageResponseBucket implements ResponseContract
{
    /** @use ArrayAccessible<UsageResponseBucketType> */
    use ArrayAccessible;

    /**
     * @param  list<TResult>  $results
     */
    private function __construct(
        public readonly string $object,
        public readonly int $startTime,
        public readonly int $endTime,
        public readonly ?string $startTimeIso,
        public readonly ?string $endTimeIso,
        public readonly array $results,
    ) {}

    /**
     * @param  UsageResponseBucketType  $attributes
     * @return self<UsageAudioSpeechesResult|UsageAudioTranscriptionsResult|UsageCodeInterpreterSessionsResult|UsageCompletionsResult|UsageCostsResult|UsageDecisionsResult|UsageEmbeddingsResult|UsageFileSearchCallsResult|UsageImagesResult|UsageModerationsResult|UsageVectorStoresResult|UsageWebSearchCallsResult>
     */
    public static function from(array $attributes): self
    {
        return new self(
            object: $attributes['object'],
            startTime: $attributes['start_time'],
            endTime: $attributes['end_time'],
            startTimeIso: $attributes['start_time_iso'] ?? null,
            endTimeIso: $attributes['end_time_iso'] ?? null,
            results: array_map(static fn (array $result): ResponseContract => match ($result['object']) {
                'organization.usage.audio_speeches.result' => UsageAudioSpeechesResult::from($result),
                'organization.usage.audio_transcriptions.result' => UsageAudioTranscriptionsResult::from($result),
                'organization.usage.code_interpreter_sessions.result' => UsageCodeInterpreterSessionsResult::from($result),
                'organization.usage.completions.result' => UsageCompletionsResult::from($result),
                'organization.costs.result' => UsageCostsResult::from($result),
                'organization.usage.decisions.result' => UsageDecisionsResult::from($result),
                'organization.usage.embeddings.result' => UsageEmbeddingsResult::from($result),
                'organization.usage.file_searches.result' => UsageFileSearchCallsResult::from($result),
                'organization.usage.images.result' => UsageImagesResult::from($result),
                'organization.usage.moderations.result' => UsageModerationsResult::from($result),
                'organization.usage.vector_stores.result' => UsageVectorStoresResult::from($result),
                'organization.usage.web_searches.result' => UsageWebSearchCallsResult::from($result),
            }, $attributes['results']),
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'object' => $this->object,
            'start_time' => $this->startTime,
            'end_time' => $this->endTime,
            'start_time_iso' => $this->startTimeIso,
            'end_time_iso' => $this->endTimeIso,
            'results' => array_map(static fn (ResponseContract $result): array => $result->toArray(), $this->results),
        ];
    }
}
