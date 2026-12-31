<?php

/**
 * @return array<string, array<string, mixed>>
 */
function usageResults(): array
{
    $grouping = ['project_id' => 'proj_abc', 'user_id' => 'user-abc', 'api_key_id' => 'key_abc'];
    $tokens = [
        'input_tokens' => 5000,
        'input_cached_tokens' => 1800,
        'input_cache_write_tokens' => 200,
        'input_cache_write_30m_tokens' => 150,
        'input_cache_write_12h_tokens' => 50,
        'input_uncached_tokens' => 3000,
        'output_tokens' => 1000,
        'input_text_tokens' => 2500,
        'output_text_tokens' => 800,
        'input_cached_text_tokens' => 1500,
        'input_audio_tokens' => 300,
        'input_cached_audio_tokens' => 100,
        'output_audio_tokens' => 100,
        'input_image_tokens' => 200,
        'input_cached_image_tokens' => 200,
        'output_image_tokens' => 100,
        'num_model_requests' => 5,
    ];

    return [
        'completions' => [
            'object' => 'organization.usage.completions.result',
            ...$tokens,
            ...$grouping,
            'model' => 'gpt-6.3-astra',
            'batch' => false,
            'service_tier' => 'default',
            'api_source' => null,
            'completion_window' => '2h',
        ],
        'decisions' => [
            'object' => 'organization.usage.decisions.result',
            ...$tokens,
            ...$grouping,
            'model' => 'gpt-6.3-astra',
            'batch' => true,
            'service_tier' => 'default',
            'api_source' => 'agents_api',
        ],
        'embeddings' => [
            'object' => 'organization.usage.embeddings.result',
            'input_tokens' => 20,
            'num_model_requests' => 2,
            ...$grouping,
            'model' => 'text-embedding-3-small',
        ],
        'moderations' => [
            'object' => 'organization.usage.moderations.result',
            'input_tokens' => 20,
            'num_model_requests' => 2,
            ...$grouping,
            'model' => 'omni-moderation-latest',
        ],
        'images' => [
            'object' => 'organization.usage.images.result',
            'images' => 2,
            'num_model_requests' => 2,
            'source' => 'image.generation',
            'size' => '1024x1024',
            ...$grouping,
            'model' => 'gpt-image-1',
        ],
        'audioSpeeches' => [
            'object' => 'organization.usage.audio_speeches.result',
            'characters' => 45,
            'num_model_requests' => 1,
            ...$grouping,
            'model' => 'tts-1',
        ],
        'audioTranscriptions' => [
            'object' => 'organization.usage.audio_transcriptions.result',
            'seconds' => 10,
            'video_seconds' => 0,
            'num_model_requests' => 1,
            ...$grouping,
            'model' => 'whisper-1',
        ],
        'vectorStores' => [
            'object' => 'organization.usage.vector_stores.result',
            'usage_bytes' => 1024,
            'project_id' => 'proj_abc',
        ],
        'codeInterpreterSessions' => [
            'object' => 'organization.usage.code_interpreter_sessions.result',
            'num_sessions' => 1,
            'project_id' => 'proj_abc',
        ],
        'fileSearchCalls' => [
            'object' => 'organization.usage.file_searches.result',
            'num_requests' => 2,
            ...$grouping,
            'vector_store_id' => 'vs_abc',
        ],
        'webSearchCalls' => [
            'object' => 'organization.usage.web_searches.result',
            'num_model_requests' => 2,
            'num_requests' => 3,
            ...$grouping,
            'model' => 'gpt-6.3-astra',
            'context_level' => 'medium',
            'api_source' => null,
        ],
        'costs' => [
            'object' => 'organization.costs.result',
            'amount' => ['value' => 0.06, 'currency' => 'usd'],
            'list_amount' => ['value' => 0.08, 'currency' => 'usd'],
            'line_item' => 'gpt-6.3-astra, input_tokens',
            'model' => 'gpt-6.3-astra',
            'model_family' => null,
            'token_type' => 'input',
            'organization_id' => 'org-abc',
            'organization_name' => 'Acme',
            'project_id' => 'proj_abc',
            'project_name' => 'Default project',
            'user_id' => 'user-abc',
            'user_email' => null,
            'api_key_id' => 'key_abc',
            'quantity' => 10000.0,
            'quantity_unit' => 'tokens',
            'api_source' => null,
            'completion_window' => null,
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function usageResource(string $type = 'completions'): array
{
    return [
        'object' => 'page',
        'data' => [
            [
                'object' => 'bucket',
                'start_time' => 1796256000,
                'end_time' => 1796342400,
                'start_time_iso' => '2026-12-03T00:00:00+00:00',
                'end_time_iso' => '2026-12-04T00:00:00+00:00',
                'results' => [usageResults()[$type]],
            ],
            [
                'object' => 'bucket',
                'start_time' => 1796342400,
                'end_time' => 1796428800,
                'start_time_iso' => '2026-12-04T00:00:00+00:00',
                'end_time_iso' => '2026-12-05T00:00:00+00:00',
                'results' => [],
            ],
        ],
        'has_more' => true,
        'next_page' => 'page_AAAAAGdGxdEiJdKOAAAAAGcqsYA=',
    ];
}
