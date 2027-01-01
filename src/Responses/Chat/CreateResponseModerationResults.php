<?php

declare(strict_types=1);

namespace OpenAI\Responses\Chat;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Moderations\ModerationResult;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type ModerationResultType from ModerationResult
 *
 * @phpstan-type ModerationResultsType array{type: 'moderation_results', model: string, results: array<int, ModerationResultType>}
 *
 * @implements ResponseContract<ModerationResultsType>
 */
final class CreateResponseModerationResults implements ResponseContract
{
    /**
     * @use ArrayAccessible<ModerationResultsType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'moderation_results'  $type
     * @param  array<int, ModerationResult>  $results
     */
    private function __construct(
        public readonly string $type,
        public readonly string $model,
        public readonly array $results,
    ) {}

    /**
     * @param  ModerationResultsType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            model: $attributes['model'],
            results: array_map(ModerationResult::from(...), $attributes['results']),
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'model' => $this->model,
            'results' => array_map(
                static fn (ModerationResult $result): array => $result->toArray(),
                $this->results,
            ),
        ];
    }
}
