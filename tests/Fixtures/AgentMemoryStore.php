<?php

/**
 * @return array<string, mixed>
 */
function agentMemoryStoreResource(): array
{
    return [
        'id' => 'memstore_abc123',
        'created_at' => 1760000000,
        'metadata' => [
            'team' => 'support',
        ],
        'name' => 'Support memory',
    ];
}

/**
 * @return array<string, mixed>
 */
function agentMemoryStoreListResource(): array
{
    return [
        'object' => 'page',
        'data' => [
            agentMemoryStoreResource(),
            [
                'id' => 'memstore_def456',
                'created_at' => 1760000200,
                'metadata' => null,
                'name' => null,
            ],
        ],
        'has_more' => false,
        'next' => null,
    ];
}
