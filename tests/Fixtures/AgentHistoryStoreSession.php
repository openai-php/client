<?php

/**
 * @return array<string, mixed>
 */
function agentHistoryStoreSessionListResource(): array
{
    return [
        'object' => 'page',
        'data' => [
            agentSessionResource(),
        ],
        'has_more' => true,
        'next' => 'cursor_abc123',
    ];
}
