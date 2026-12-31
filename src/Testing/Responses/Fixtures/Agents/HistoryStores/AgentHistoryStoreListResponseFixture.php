<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\HistoryStores;

final class AgentHistoryStoreListResponseFixture
{
    public const ATTRIBUTES = [
        'object' => 'page',
        'data' => [
            [
                'id' => 'histstore_abc123',
                'created_at' => 1760000000,
                'metadata' => [
                    'team' => 'support',
                ],
                'name' => 'Support history',
            ],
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
