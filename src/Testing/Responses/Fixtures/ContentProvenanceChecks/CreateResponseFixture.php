<?php

namespace OpenAI\Testing\Responses\Fixtures\ContentProvenanceChecks;

final class CreateResponseFixture
{
    public const ATTRIBUTES = [
        'object' => 'content_provenance_check',
        'created_at' => 1_778_000_000,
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
