<?php

/**
 * @return array<string, mixed>
 */
function contentProvenanceCheckResource(): array
{
    return [
        'object' => 'content_provenance_check',
        'created_at' => 1778000000,
        'results' => [
            [
                'type' => 'c2pa',
                'outcome' => 'detected',
                'validation_state' => 'trusted',
                'issuer' => 'OpenAI OpCo, LLC',
                'model' => 'gpt-image',
                'generated_at' => '2026-07-27T18:34:12Z',
            ],
            [
                'type' => 'synthid',
                'outcome' => 'not_detected',
                'model' => null,
                'generated_at' => null,
            ],
        ],
    ];
}
