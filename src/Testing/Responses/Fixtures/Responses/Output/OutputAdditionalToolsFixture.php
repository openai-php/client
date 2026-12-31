<?php

namespace OpenAI\Testing\Responses\Fixtures\Responses\Output;

final class OutputAdditionalToolsFixture
{
    public const ATTRIBUTES = [
        'id' => 'at_123',
        'type' => 'additional_tools',
        'role' => 'assistant',
        'tools' => [
            [
                'type' => 'web_search',
                'search_context_size' => 'medium',
                'user_location' => null,
            ],
        ],
    ];
}
