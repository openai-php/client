<?php

/**
 * @return array<string, mixed>
 */
function webhookEndpointResource(): array
{
    return [
        'id' => 'whe_abc123',
        'object' => 'webhook_endpoint',
        'created_at' => 1760000000,
        'name' => 'Production',
        'url' => 'https://example.com/webhooks/openai',
        'event_types' => [
            'response.completed',
            'batch.completed',
        ],
        'signing_secret_hint' => 'whsec_***',
        'updated_at' => 1760000100,
    ];
}

/**
 * @return array<string, mixed>
 */
function webhookEndpointWithSecretResource(): array
{
    return [
        ...webhookEndpointResource(),
        'signing_secret' => 'whsec_dGVzdC1zaWduaW5nLXNlY3JldA==',
    ];
}

/**
 * @return array<string, mixed>
 */
function webhookEndpointListResource(): array
{
    return [
        'object' => 'list',
        'data' => [
            webhookEndpointResource(),
            [
                'id' => 'whe_def456',
                'object' => 'webhook_endpoint',
                'created_at' => 1750000000,
                'name' => 'Staging',
                'url' => 'https://staging.example.com/webhooks/openai',
                'event_types' => [
                    'response.completed',
                ],
                'signing_secret_hint' => null,
                'updated_at' => null,
            ],
        ],
        'first_id' => 'whe_abc123',
        'last_id' => 'whe_def456',
        'has_more' => true,
    ];
}

/**
 * @return array<string, mixed>
 */
function webhookEndpointDeleteResource(): array
{
    return [
        'id' => 'whe_abc123',
        'object' => 'webhook_endpoint.deleted',
        'deleted' => true,
    ];
}

/**
 * @return array<string, mixed>
 */
function webhookEndpointTestResource(): array
{
    return [
        'object' => 'webhook_endpoint.test',
        'webhook_endpoint_id' => 'whe_abc123',
        'event_type' => 'response.completed',
        'status_code' => 404,
        'success' => true,
    ];
}
