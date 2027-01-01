<?php

/**
 * @return array<string, mixed>
 */
function moderationResource(): array
{
    return [
        'id' => 'modr-5MWoLO',
        'model' => 'text-moderation-001',
        'results' => [
            [
                'categories' => [
                    'hate' => false,
                    'hate/threatening' => true,
                    'harassment' => false,
                    'harassment/threatening' => false,
                    'self-harm' => false,
                    'self-harm/intent' => false,
                    'self-harm/instructions' => false,
                    'sexual' => false,
                    'sexual/minors' => false,
                    'violence' => true,
                    'violence/graphic' => false,
                ],
                'category_scores' => [
                    'hate' => 0.22714105248451233,
                    'hate/threatening' => 0.4132447838783264,
                    'harassment' => 0.1602763684674149,
                    'harassment/threatening' => 0.1602763684674149,
                    'self-harm' => 0.005232391878962517,
                    'self-harm/intent' => 0.005134391873962517,
                    'self-harm/instructions' => 0.005132591874962517,
                    'sexual' => 0.01407341007143259,
                    'sexual/minors' => 0.0038522258400917053,
                    'violence' => 0.9223177433013916,
                    'violence/graphic' => 0.036865197122097015,
                ],
                'flagged' => true,
            ],
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function moderationOmniResource(): array
{
    return [
        'id' => 'modr-5MWoLO',
        'model' => 'omni-moderation-001',
        'results' => [
            [
                'categories' => [
                    'hate' => false,
                    'hate/threatening' => true,
                    'harassment' => false,
                    'harassment/threatening' => false,
                    'illicit' => false,
                    'illicit/violent' => true,
                    'self-harm' => false,
                    'self-harm/intent' => false,
                    'self-harm/instructions' => false,
                    'sexual' => false,
                    'sexual/minors' => false,
                    'violence' => false,
                    'violence/graphic' => false,
                ],
                'category_scores' => [
                    'hate' => 0.22714105248451233,
                    'hate/threatening' => 0.4132447838783264,
                    'illicit' => 0.1602763684674149,
                    'illicit/violent' => 0.9223177433013916,
                    'harassment' => 0.1602763684674149,
                    'harassment/threatening' => 0.1602763684674149,
                    'self-harm' => 0.005232391878962517,
                    'self-harm/intent' => 0.005134391873962517,
                    'self-harm/instructions' => 0.005132591874962517,
                    'sexual' => 0.01407341007143259,
                    'sexual/minors' => 0.0038522258400917053,
                    'violence' => 0.4132447838783264,
                    'violence/graphic' => 0.036865197122097015,
                ],
                'flagged' => true,
                'category_applied_input_types' => [
                    'hate' => ['text'],
                    'hate/threatening' => ['text'],
                    'harassment' => ['text'],
                    'harassment/threatening' => ['text'],
                    'self-harm' => ['text'],
                    'self-harm/intent' => ['text'],
                    'self-harm/instructions' => ['text'],
                    'sexual' => ['text'],
                    'sexual/minors' => ['text'],
                    'violence' => ['text'],
                    'violence/graphic' => ['text'],
                    'illicit' => ['text'],
                    'illicit/violent' => ['text'],
                ],
            ],
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function moderationOmniWithTextAndImageResource(): array
{
    return [
        'id' => 'modr-5MWoLO',
        'model' => 'omni-moderation-001',
        'results' => [
            [
                'categories' => [
                    'hate' => false,
                    'hate/threatening' => false,
                    'harassment' => false,
                    'harassment/threatening' => false,
                    'illicit' => false,
                    'illicit/violent' => false,
                    'self-harm' => false,
                    'self-harm/intent' => false,
                    'self-harm/instructions' => false,
                    'sexual' => false,
                    'sexual/minors' => false,
                    'violence' => true,
                    'violence/graphic' => true,
                ],
                'category_scores' => [
                    'hate' => 0.22714105248451233,
                    'hate/threatening' => 0.4132447838783264,
                    'illicit' => 0.1602763684674149,
                    'illicit/violent' => 0.9223177433013916,
                    'harassment' => 0.1602763684674149,
                    'harassment/threatening' => 0.1602763684674149,
                    'self-harm' => 0.005232391878962517,
                    'self-harm/intent' => 0.005134391873962517,
                    'self-harm/instructions' => 0.005132591874962517,
                    'sexual' => 0.01407341007143259,
                    'sexual/minors' => 0.0038522258400917053,
                    'violence' => 0.4132447838783264,
                    'violence/graphic' => 5.7929166992142E-5,
                ],
                'flagged' => true,
                'category_applied_input_types' => [
                    'hate' => ['text'],
                    'hate/threatening' => ['text'],
                    'harassment' => ['text'],
                    'harassment/threatening' => ['text'],
                    'self-harm' => ['text', 'image'],
                    'self-harm/intent' => ['text', 'image'],
                    'self-harm/instructions' => ['text', 'image'],
                    'sexual' => ['text', 'image'],
                    'sexual/minors' => ['text', 'image'],
                    'violence' => ['text', 'image'],
                    'violence/graphic' => ['text', 'image'],
                    'illicit' => ['text'],
                    'illicit/violent' => ['text'],
                ],
            ],
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function inlineModerationResult(): array
{
    return [
        'type' => 'moderation_result',
        'model' => 'omni-moderation-latest',
        'categories' => [
            'harassment' => true,
            'illicit' => false,
            'violence' => true,
        ],
        'category_scores' => [
            'harassment' => 0.3998791611998704,
            'illicit' => 0.0943894540155202,
            'violence' => 0.9530094249314258,
        ],
        'flagged' => true,
        'category_applied_input_types' => [
            'harassment' => ['text'],
            'illicit' => ['text'],
            'violence' => ['text'],
        ],
    ];
}

/**
 * @return array<string, string>
 */
function inlineModerationError(): array
{
    return [
        'type' => 'error',
        'code' => 'server_error',
        'message' => 'The output could not be moderated.',
    ];
}

/**
 * @return array<string, mixed>
 */
function responseModeration(): array
{
    return [
        'input' => inlineModerationResult(),
        'output' => inlineModerationError(),
    ];
}

/**
 * @return array<string, mixed>
 */
function chatModeration(): array
{
    return [
        'input' => [
            'type' => 'moderation_results',
            'model' => 'omni-moderation-latest',
            'results' => [inlineModerationResult()],
        ],
        'output' => inlineModerationError(),
    ];
}
