<?php

use OpenAI\Enums\Moderations\Category;
use OpenAI\Responses\Moderations\CreateResponseCategory;
use OpenAI\Responses\Moderations\ModerationResult;

test('from and to array', function () {
    $result = ModerationResult::from(inlineModerationResult());

    expect($result)
        ->type->toBe('moderation_result')
        ->model->toBe('omni-moderation-latest')
        ->flagged->toBeTrue()
        ->categories->toHaveCount(3)
        ->categories->each->toBeInstanceOf(CreateResponseCategory::class)
        ->categoryAppliedInputTypes->toBe(['harassment' => ['text'], 'illicit' => ['text'], 'violence' => ['text']]);

    expect($result->categories['violence'])
        ->category->toBe(Category::Violence)
        ->violated->toBeTrue()
        ->score->toBe(0.9530094249314258);

    expect($result->toArray())
        ->toEqual(inlineModerationResult());
});

test('from and to array without the applied input types', function () {
    $attributes = inlineModerationResult();
    unset($attributes['category_applied_input_types']);

    $result = ModerationResult::from($attributes);

    expect($result->categoryAppliedInputTypes)->toBeNull();
    expect($result->toArray())->toEqual($attributes);
});
