<?php

use OpenAI\Responses\Responses\Format\JsonSchemaFormat;
use OpenAI\Responses\Responses\Format\TextFormat;
use OpenAI\Responses\Responses\Output\OutputConfigurationUpdate;
use OpenAI\Responses\Responses\Output\OutputConfigurationUpdateToolReference;
use OpenAI\Responses\Responses\Tool\ApplyPatchTool;
use OpenAI\Responses\Responses\Tool\FunctionTool;
use OpenAI\Testing\Responses\Fixtures\Responses\Output\OutputConfigurationUpdateFixture;

test('from', function () {
    $response = OutputConfigurationUpdate::from(OutputConfigurationUpdateFixture::ATTRIBUTES);

    expect($response->id)->toBe('cu_123')
        ->and($response->type)->toBe('configuration_update')
        ->and($response->reasoning->effort)->toBe('high')
        ->and($response->reasoning->experimental->persistent->deadline)->toBe('24h')
        ->and($response->text->format)->toBeInstanceOf(JsonSchemaFormat::class)
        ->and($response->tools->replace[0]->definition)->toBeInstanceOf(ApplyPatchTool::class)
        ->and($response->tools->replace[1]->reference->type)->toBe('web_search')
        ->and($response['reasoning'])->toBe(OutputConfigurationUpdateFixture::ATTRIBUTES['reasoning'])
        ->and($response->toArray())->toBe(OutputConfigurationUpdateFixture::ATTRIBUTES);
});

test('only id and type', function () {
    $attributes = ['id' => 'cu_123', 'type' => 'configuration_update'];
    $response = OutputConfigurationUpdate::from($attributes);

    expect($response->reasoning)->toBeNull()
        ->and($response->text)->toBeNull()
        ->and($response->tools)->toBeNull()
        ->and($response->toArray())->toBe($attributes);
});

test('omits null optional settings', function () {
    $attributes = ['id' => 'cu_123', 'type' => 'configuration_update'];

    expect(OutputConfigurationUpdate::from([
        ...$attributes,
        'reasoning' => null,
        'text' => null,
        'tools' => null,
    ])->toArray())->toBe($attributes)
        ->and(OutputConfigurationUpdate::from([
            ...$attributes,
            'reasoning' => ['effort' => null, 'experimental' => null],
            'text' => ['format' => [
                'name' => 'result',
                'schema' => ['type' => 'object'],
                'type' => 'json_schema',
                'strict' => null,
            ]],
            'tools' => ['add' => null, 'remove' => null],
        ])->toArray())->toBe([
            ...$attributes,
            'reasoning' => [],
            'text' => ['format' => [
                'name' => 'result',
                'schema' => ['type' => 'object'],
                'type' => 'json_schema',
            ]],
            'tools' => [],
        ]);
});

test('incremental tool update and plain text', function () {
    $attributes = [
        'id' => 'cu_123',
        'type' => 'configuration_update',
        'text' => ['format' => ['type' => 'text']],
        'tools' => [
            'add' => [
                ['definition' => ['type' => 'apply_patch', 'allowed_callers' => null]],
                ['reference' => ['type' => 'function', 'name' => 'lookup']],
            ],
            'remove' => [['type' => 'mcp', 'server_label' => 'catalog']],
        ],
    ];

    $response = OutputConfigurationUpdate::from($attributes);

    expect($response->text->format)->toBeInstanceOf(TextFormat::class)
        ->and($response->tools->add[0]->definition)->toBeInstanceOf(ApplyPatchTool::class)
        ->and($response->tools->add[1]->reference->name)->toBe('lookup')
        ->and($response->tools->remove[0]->serverLabel)->toBe('catalog')
        ->and($response->tools->replace)->toBeNull()
        ->and($response->toArray())->toBe($attributes);
});

test('parses and serializes a function tool definition in add', function () {
    $attributes = [
        'id' => 'cu_123',
        'type' => 'configuration_update',
        'tools' => ['add' => [['definition' => [
            'name' => 'lookup',
            'parameters' => ['type' => 'object'],
            'strict' => true,
            'type' => 'function',
            'description' => 'Looks up a catalog entry.',
            'allowed_callers' => ['direct'],
            'output_schema' => ['type' => 'string'],
            'defer_loading' => false,
        ]]]],
    ];

    $response = OutputConfigurationUpdate::from($attributes);

    expect($response->tools->add[0]->definition)->toBeInstanceOf(FunctionTool::class)
        ->and($response->toArray())->toBe($attributes);
});

test('keeps empty tool update lists', function (array $tools) {
    $attributes = ['id' => 'cu_123', 'type' => 'configuration_update', 'tools' => $tools];

    expect(OutputConfigurationUpdate::from($attributes)->toArray())->toBe($attributes);
})->with([
    'replace' => [['replace' => []]],
    'add and remove' => [['add' => [], 'remove' => []]],
]);

test('tool reference shapes', function (array $reference) {
    $attributes = [
        'id' => 'cu_123',
        'type' => 'configuration_update',
        'tools' => ['remove' => [$reference]],
    ];

    $response = OutputConfigurationUpdate::from($attributes);

    expect($response->tools->remove[0])->toBeInstanceOf(OutputConfigurationUpdateToolReference::class)
        ->type->toBe($reference['type'])
        ->name->toBe($reference['name'] ?? null)
        ->namespace->toBe($reference['namespace'] ?? null)
        ->serverLabel->toBe($reference['server_label'] ?? null)
        ->and($response->toArray())->toBe($attributes);
})->with([
    'function' => [['type' => 'function', 'name' => 'lookup', 'namespace' => 'catalog']],
    'custom' => [['type' => 'custom', 'name' => 'search', 'namespace' => 'catalog']],
    'namespace' => [['type' => 'namespace', 'name' => 'catalog']],
    'MCP method' => [['type' => 'mcp', 'name' => 'lookup', 'server_label' => 'catalog']],
    'MCP server' => [['type' => 'mcp', 'server_label' => 'catalog']],
    'hosted' => [['type' => 'image_generation']],
]);

test('fake', function () {
    expect(OutputConfigurationUpdate::fake()->toArray())->toBe(OutputConfigurationUpdateFixture::ATTRIBUTES);
});
