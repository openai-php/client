<?php

/**
 * @return array<string, mixed>
 */
function agentMemoryNoteResource(): array
{
    return [
        'id' => 'note_abc123',
        'content' => 'The customer prefers email over phone calls.',
        'created_at' => 1760000000,
        'path' => 'customers/acme/preferences.md',
        'revision' => 1,
        'updated_at' => 1760000000,
    ];
}

/**
 * @return array<string, mixed>
 */
function agentMemoryNoteListResource(): array
{
    return [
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

/**
 * @return array<string, mixed>
 */
function agentMemoryNoteDeleteResource(): array
{
    return [
        'id' => 'note_abc123',
        'deleted' => true,
    ];
}
