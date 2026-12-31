<?php

namespace OpenAI\Testing\Responses\Fixtures\Usage;

final class UsageResponseFixture
{
    public const ATTRIBUTES = [
        'object' => 'page',
        'data' => [
            [
                'object' => 'bucket',
                'start_time' => 1_796_256_000,
                'end_time' => 1_796_342_400,
                'start_time_iso' => '2026-12-03T00:00:00+00:00',
                'end_time_iso' => '2026-12-04T00:00:00+00:00',
                'results' => [
                    [
                        'object' => 'organization.usage.completions.result',
                        'input_tokens' => 5000,
                        'output_tokens' => 1000,
                        'num_model_requests' => 5,
                    ],
                ],
            ],
        ],
        'has_more' => false,
        'next_page' => null,
    ];
}
