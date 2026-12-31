<?php

use OpenAI\Responses\Responses\Tool\CodeInterpreterTool;

test('from', function () {
    $attributes = [
        'container' => 'cntr_123',
        'type' => 'code_interpreter',
        'allowed_callers' => ['programmatic'],
    ];

    $response = CodeInterpreterTool::from($attributes);

    expect($response)
        ->toBeInstanceOf(CodeInterpreterTool::class)
        ->allowedCallers->toBe(['programmatic'])
        ->toArray()->toBe($attributes);
});

test('from with memory limit and network policy', function () {
    $attributes = [
        'container' => [
            'file_ids' => ['file-abc123'],
            'type' => 'auto',
            'memory_limit' => '4g',
            'network_policy' => [
                'type' => 'allowlist',
                'allowed_domains' => ['api.example.com'],
            ],
        ],
        'type' => 'code_interpreter',
    ];

    $response = CodeInterpreterTool::from($attributes);

    expect($response->toArray())->toBe($attributes)
        ->and($response->container)
        ->memoryLimit->toBe('4g')
        ->networkPolicy->toBe(['type' => 'allowlist', 'allowed_domains' => ['api.example.com']]);
});
