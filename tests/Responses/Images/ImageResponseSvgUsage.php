<?php

use OpenAI\Responses\Images\ImageResponseSvgUsage;

test('from and to array', function () {
    $attributes = [
        'model' => 'svg-author',
        'input_tokens' => 20,
        'output_tokens' => 30,
        'total_tokens' => 50,
        'reasoning_tokens' => 10,
    ];
    $svgUsage = ImageResponseSvgUsage::from($attributes);

    expect($svgUsage)
        ->toBeInstanceOf(ImageResponseSvgUsage::class)
        ->model->toBe('svg-author')
        ->inputTokens->toBe(20)
        ->outputTokens->toBe(30)
        ->totalTokens->toBe(50)
        ->reasoningTokens->toBe(10);

    expect($svgUsage->toArray())->toBe($attributes);
});
