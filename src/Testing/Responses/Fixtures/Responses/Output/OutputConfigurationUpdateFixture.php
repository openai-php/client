<?php

namespace OpenAI\Testing\Responses\Fixtures\Responses\Output;

final class OutputConfigurationUpdateFixture
{
    public const ATTRIBUTES = [
        'id' => 'cu_123',
        'type' => 'configuration_update',
        'reasoning' => [
            'effort' => 'high',
            'experimental' => ['persistent' => ['deadline' => '24h']],
        ],
        'text' => [
            'format' => [
                'name' => 'result',
                'schema' => ['type' => 'object'],
                'type' => 'json_schema',
                'description' => 'Result format',
                'strict' => false,
            ],
        ],
        'tools' => [
            'replace' => [
                ['definition' => ['type' => 'apply_patch', 'allowed_callers' => null]],
                ['reference' => ['type' => 'web_search']],
            ],
        ],
    ];
}
