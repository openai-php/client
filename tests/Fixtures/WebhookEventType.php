<?php

/**
 * @return array<string, mixed>
 */
function webhookEventTypeListResource(): array
{
    return [
        'object' => 'list',
        'data' => [
            'response.completed',
            'response.failed',
            'batch.completed',
        ],
    ];
}
