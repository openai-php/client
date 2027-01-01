<?php

use OpenAI\Responses\Responses\Output\OutputAdditionalTools;
use OpenAI\Responses\Responses\Tool\WebSearchTool;
use OpenAI\Testing\Responses\Fixtures\Responses\Output\OutputAdditionalToolsFixture;

test('from', function () {
    $response = OutputAdditionalTools::from(OutputAdditionalToolsFixture::ATTRIBUTES);

    expect($response)
        ->toBeInstanceOf(OutputAdditionalTools::class)
        ->id->toBe('at_123')
        ->type->toBe('additional_tools')
        ->role->toBe('assistant')
        ->tools->toHaveCount(1)
        ->tools->{0}->toBeInstanceOf(WebSearchTool::class);
});

test('as array accessible', function () {
    $response = OutputAdditionalTools::from(OutputAdditionalToolsFixture::ATTRIBUTES);

    expect($response['role'])->toBe('assistant');
});

test('to array', function () {
    $response = OutputAdditionalTools::from(OutputAdditionalToolsFixture::ATTRIBUTES);

    expect($response->toArray())->toBe(OutputAdditionalToolsFixture::ATTRIBUTES);
});

test('fake', function () {
    expect(OutputAdditionalTools::fake()->toArray())->toBe(OutputAdditionalToolsFixture::ATTRIBUTES);
});
