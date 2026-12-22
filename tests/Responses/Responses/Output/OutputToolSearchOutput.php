<?php

use OpenAI\Responses\Responses\Output\OutputToolSearchOutput;
use OpenAI\Responses\Responses\Tool\WebSearchTool;

test('from', function (): void {
    $response = OutputToolSearchOutput::from(outputToolSearchOutput());

    expect($response)
        ->toBeInstanceOf(OutputToolSearchOutput::class)
        ->id->toBe('tso_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->callId->toBe('call_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->execution->toBe('server')
        ->status->toBe('completed')
        ->tools->toBeArray()
        ->tools->toHaveCount(1)
        ->tools->{0}->toBeInstanceOf(WebSearchTool::class)
        ->type->toBe('tool_search_output')
        ->createdBy->toBe('user_123');
});

test('as array accessible', function (): void {
    $response = OutputToolSearchOutput::from(outputToolSearchOutput());

    expect($response['id'])->toBe('tso_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c');
});

test('to array', function (): void {
    $response = OutputToolSearchOutput::from(outputToolSearchOutput());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(outputToolSearchOutput());
});

test('preserves defer_loading for supported tools', function (string $type, ?bool $deferLoading): void {
    $tool = match ($type) {
        'function', 'namespace.function' => toolFunctionProgrammatic(),
        'custom', 'namespace.custom' => toolCustom(),
        'mcp' => toolRemoteMcp(),
    };

    if ($deferLoading === null) {
        unset($tool['defer_loading']);
    } else {
        $tool['defer_loading'] = $deferLoading;
    }

    if (str_starts_with($type, 'namespace.')) {
        $namespace = toolNamespace();
        $namespace['tools'] = [$tool];
        $tool = $namespace;
    }

    $attributes = outputToolSearchOutput();
    $attributes['tools'] = [$tool];

    expect(OutputToolSearchOutput::from($attributes)->toArray())->toBe($attributes);
})->with(['function', 'namespace.function', 'custom', 'namespace.custom', 'mcp'])->with([true, false, null]);
