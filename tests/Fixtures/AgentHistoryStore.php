<?php

/**
 * @return array<string, mixed>
 */
function agentHistoryStoreResource(): array
{
    return [
        'id' => 'histstore_abc123',
        'created_at' => 1760000000,
        'metadata' => [
            'team' => 'support',
        ],
        'name' => 'Support history',
    ];
}

/**
 * @return array<string, mixed>
 */
function agentHistoryStoreListResource(): array
{
    return [
        'object' => 'page',
        'data' => [
            agentHistoryStoreResource(),
            [
                'id' => 'histstore_def456',
                'created_at' => 1760000200,
                'metadata' => null,
                'name' => null,
            ],
        ],
        'has_more' => false,
        'next' => null,
    ];
}

/**
 * @return array<string, mixed>
 */
function agentHistoryStoreDeleteResource(): array
{
    return [
        'id' => 'histstore_abc123',
        'deleted' => true,
    ];
}
