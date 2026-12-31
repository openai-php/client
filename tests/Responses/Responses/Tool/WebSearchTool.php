<?php

use OpenAI\Responses\Responses\Tool\WebSearchImageSettings;
use OpenAI\Responses\Responses\Tool\WebSearchTool;
use OpenAI\Responses\Responses\Tool\WebSearchUserLocation;

test('from', function () {
    $response = WebSearchTool::from(toolWebSearchPreview());

    expect($response)
        ->toBeInstanceOf(WebSearchTool::class)
        ->type->toBe('web_search_preview')
        ->searchContextSize->toBe('medium')
        ->userLocation->toBeInstanceOf(WebSearchUserLocation::class)
        ->searchContentTypes->toBe(['image', 'text'])
        ->imageSettings->toBeInstanceOf(WebSearchImageSettings::class)
        ->imageSettings->maxResults->toBe(3)
        ->imageSettings->caption->toBeTrue();
});

test('from without image search settings', function () {
    $payload = toolWebSearchPreview();
    unset($payload['search_content_types'], $payload['image_settings']);

    $response = WebSearchTool::from($payload);

    expect($response)
        ->toBeInstanceOf(WebSearchTool::class)
        ->searchContentTypes->toBeNull()
        ->imageSettings->toBeNull();

    expect($response->toArray())
        ->toBe($payload)
        ->not->toHaveKeys(['search_content_types', 'image_settings']);
});

test('from without a context size', function () {
    $response = WebSearchTool::from(['type' => 'web_search']);

    expect($response->searchContextSize)->toBeNull()
        ->and($response->toArray())->toBe(['type' => 'web_search', 'search_context_size' => null, 'user_location' => null]);
});

test('from with filters and external web access', function () {
    $payload = [
        'type' => 'web_search',
        'search_context_size' => 'medium',
        'user_location' => null,
        'filters' => ['allowed_domains' => ['pubmed.ncbi.nlm.nih.gov']],
        'external_web_access' => false,
    ];

    $response = WebSearchTool::from($payload);

    expect($response)
        ->filters->allowedDomains->toBe(['pubmed.ncbi.nlm.nih.gov'])
        ->externalWebAccess->toBeFalse();

    expect($response->toArray())->toBe($payload);
});

test('from with blocked domains and return token budget', function () {
    $payload = [
        'type' => 'web_search',
        'search_context_size' => 'medium',
        'user_location' => null,
        'search_content_types' => ['text'],
        'filters' => ['blocked_domains' => ['ai.pydantic.dev']],
        'return_token_budget' => 'default',
    ];

    $response = WebSearchTool::from($payload);

    expect($response)
        ->filters->blockedDomains->toBe(['ai.pydantic.dev'])
        ->returnTokenBudget->toBe('default');

    expect($response->toArray())->toBe($payload);
});

test('to array', function () {
    $response = WebSearchTool::from(toolWebSearchPreview());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(toolWebSearchPreview());
});
