<?php

namespace OpenAI\Testing\Responses\Fixtures\Agents\MemoryStores\Notes;

final class AgentMemoryNoteResponseFixture
{
    public const ATTRIBUTES = [
        'id' => 'note_abc123',
        'content' => 'The customer prefers email over phone calls.',
        'created_at' => 1760000000,
        'path' => 'customers/acme/preferences.md',
        'revision' => 1,
        'updated_at' => 1760000000,
    ];
}
