<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\MemoryStores;

final class AgentMemoryStoreListResponseFixture
{
    public const ATTRIBUTES = [
        'object' => 'page',
        'data' => [
            [
                'id' => 'memstore_abc123',
                'created_at' => 1760000000,
                'metadata' => [
                    'team' => 'support',
                ],
                'name' => 'Support memory',
            ],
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
