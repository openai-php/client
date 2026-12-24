<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\MemoryStores\Notes;

final class AgentMemoryNoteListResponseFixture
{
    public const ATTRIBUTES = [
        'object' => 'list',
        'data' => [
            [
                'id' => 'note_abc123',
                'created_at' => 1760000000,
                'path' => 'customers/acme/preferences.md',
                'revision' => 1,
                'updated_at' => 1760000000,
            ],
            [
                'id' => 'note_def456',
                'created_at' => 1760000200,
                'path' => 'customers/acme/orders.md',
                'revision' => 3,
                'updated_at' => 1760000400,
            ],
        ],
        'first_id' => 'note_abc123',
        'last_id' => 'note_def456',
        'has_more' => false,
    ];
}
