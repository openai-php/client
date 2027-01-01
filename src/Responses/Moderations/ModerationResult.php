<?php

declare(strict_types=1);

namespace OpenAI\Responses\Moderations;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type ModerationResultType array{type: 'moderation_result', model: string, categories: array<string, bool>, category_scores: array<string, float>, flagged: bool, category_applied_input_types?: array<string, array<int, string>>}
 *
 * @implements ResponseContract<ModerationResultType>
 */
final class ModerationResult implements ResponseContract
{
    /**
     * @use ArrayAccessible<ModerationResultType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'moderation_result'  $type
     * @param  array<string, CreateResponseCategory>  $categories
     * @param  array<string, array<int, string>>|null  $categoryAppliedInputTypes
     */
    private function __construct(
        public readonly string $type,
        public readonly string $model,
        public readonly array $categories,
        public readonly bool $flagged,
        public readonly ?array $categoryAppliedInputTypes,
    ) {}

    /**
     * @param  ModerationResultType  $attributes
     */
    public static function from(array $attributes): self
    {
        $result = CreateResponseResult::from($attributes);

        return new self(
            type: $attributes['type'],
            model: $attributes['model'],
            categories: $result->categories,
            flagged: $result->flagged,
            categoryAppliedInputTypes: $result->categoryAppliedInputTypes,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'type' => $this->type,
            'model' => $this->model,
            'categories' => array_map(
                static fn (CreateResponseCategory $category): bool => $category->violated,
                $this->categories,
            ),
            'category_scores' => array_map(
                static fn (CreateResponseCategory $category): float => $category->score,
                $this->categories,
            ),
            'flagged' => $this->flagged,
        ];

        if ($this->categoryAppliedInputTypes !== null) {
            $data['category_applied_input_types'] = $this->categoryAppliedInputTypes;
        }

        return $data;
    }
}
