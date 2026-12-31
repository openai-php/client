<?php

/**
 * @return array<string, mixed>
 */
function chatCompletion(): array
{
    return [
        'id' => 'chatcmpl-123',
        'object' => 'chat.completion',
        'created' => 1677652288,
        'model' => 'gpt-3.5-turbo',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => "\n\nHello there, how may I assist you today?",
                ],
                'logprobs' => null,
                'finish_reason' => 'stop',
            ],
        ],
        'usage' => [
            'prompt_tokens' => 9,
            'completion_tokens' => 12,
            'total_tokens' => 21,
            'prompt_tokens_details' => [
                'cached_tokens' => 5,
                'cache_write_tokens' => 1,
            ],
            'completion_tokens_details' => [
                'reasoning_tokens' => 0,
                'accepted_prediction_tokens' => 0,
                'rejected_prediction_tokens' => 0,
            ],
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionList(): array
{
    return [
        'object' => 'list',
        'data' => [
            chatCompletion(),
        ],
        'first_id' => 'chatcmpl-123',
        'last_id' => 'chatcmpl-123',
        'has_more' => false,
    ];
}

/**
 * A stored chat completion, as the list, retrieve and update endpoints return it.
 *
 * @return array<string, mixed>
 */
function chatCompletionStored(): array
{
    return [
        'object' => 'chat.completion',
        'id' => 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2',
        'model' => 'gpt-4o-2024-08-06',
        'created' => 1738960610,
        'request_id' => 'req_ded8ab984ec4bf840f37566c1011c417',
        'tool_choice' => null,
        'usage' => [
            'total_tokens' => 31,
            'completion_tokens' => 18,
            'prompt_tokens' => 13,
        ],
        'seed' => 4944116822809979520,
        'top_p' => 1.0,
        'temperature' => 1.0,
        'presence_penalty' => 0.0,
        'frequency_penalty' => 0.0,
        'system_fingerprint' => 'fp_50cad350e4',
        'input_user' => null,
        'service_tier' => 'default',
        'tools' => null,
        'metadata' => [
            'topic' => 'greeting',
        ],
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'content' => 'Hello! How can I help you today?',
                    'role' => 'assistant',
                    'tool_calls' => null,
                    'function_call' => null,
                ],
                'finish_reason' => 'stop',
                'logprobs' => null,
            ],
        ],
        'response_format' => null,
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionMessages(): array
{
    return [
        'object' => 'list',
        'data' => [
            [
                'id' => 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2-0',
                'role' => 'user',
                'content' => 'What is in this image?',
                'name' => null,
                'content_parts' => [
                    [
                        'type' => 'text',
                        'text' => 'What is in this image?',
                    ],
                    [
                        'type' => 'image_url',
                        'image_url' => [
                            'url' => 'https://example.com/cat.png',
                            'detail' => 'auto',
                        ],
                    ],
                ],
            ],
            [
                'id' => 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2-1',
                'role' => 'developer',
                'content' => 'Answer in one sentence.',
                'name' => null,
                'content_parts' => null,
            ],
        ],
        'first_id' => 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2-0',
        'last_id' => 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2-1',
        'has_more' => false,
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionDeleted(): array
{
    return [
        'id' => 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2',
        'object' => 'chat.completion.deleted',
        'deleted' => true,
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionOpenRouter(): array
{
    return [
        'id' => 'gen-123',
        'object' => 'chat.completion',
        'created' => 1744873707,
        'model' => 'mistral/ministral-8b',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => 'Hello! How can I assist you today?',
                ],
                'logprobs' => null,
                'finish_reason' => 'stop',
            ],
        ],
        'usage' => [
            'prompt_tokens' => 13,
            'completion_tokens' => 20,
            'total_tokens' => 33,
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionLiteLlmImage(): array
{
    return [
        'id' => 'chatcmpl-123',
        'created' => 1700000000,
        'model' => 'litellm/gpt-4o-vision-preview',
        'object' => 'chat.completion',
        'choices' => [
            [
                'finish_reason' => 'stop',
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'images' => [
                        [
                            'image_url' => [
                                'url' => 'data:image/png;base64,xxx',
                                'detail' => 'auto',
                            ],
                            'index' => 0,
                            'type' => 'image_url',
                        ],
                    ],
                ],
                'thinking_blocks' => [],
            ],
        ],
        'usage' => [
            'prompt_tokens' => 21,
            'completion_tokens' => 36,
            'total_tokens' => 57,
            'prompt_tokens_details' => [
                'cached_tokens' => 0,
            ],
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionOpenRouterOpenAI(): array
{
    return [
        'id' => 'gen-123',
        'provider' => 'OpenAI',
        'model' => 'openai/gpt-4o-mini',
        'object' => 'chat.completion',
        'created' => 1744900650,
        'system_fingerprint' => 'fp_0392822090',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => 'Hello! How can I assist you today?',
                    'refusal' => null,
                    'reasoning' => null,
                ],
                'logprobs' => null,
                'finish_reason' => 'stop',
                'native_finish_reason' => 'stop',
            ],
        ],
        'usage' => [
            'prompt_tokens' => 21,
            'completion_tokens' => 21,
            'total_tokens' => 42,
            'prompt_tokens_details' => [
                'cached_tokens' => 0,
            ],
            'completion_tokens_details' => [
                'reasoning_tokens' => 0,
            ],
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionOpenRouterGoogle(): array
{
    return [
        'id' => 'gen-123',
        'provider' => 'Google',
        'model' => 'google/gemini-2.5-pro-preview-03-25',
        'object' => 'chat.completion',
        'created' => 1744910839,
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => 'Hello there! I\'m a large language model, trained by Google.',
                    'refusal' => null,
                    'reasoning' => null,
                ],
                'logprobs' => null,
                'finish_reason' => 'stop',
                'native_finish_reason' => 'STOP',
            ],
        ],
        'usage' => [
            'prompt_tokens' => 10,
            'completion_tokens' => 138,
            'total_tokens' => 148,
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionOpenRouterXAI(): array
{
    return [
        'id' => 'gen-123',
        'provider' => 'xAI',
        'model' => 'x-ai/grok-3-mini-beta',
        'object' => 'chat.completion',
        'created' => 1744911228,
        'system_fingerprint' => 'fp_d133ae3397',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => 'Hello! I\'m Grok, an AI model created by xAI.',
                    'refusal' => null,
                    'reasoning' => 'First, the user is asking "Hello! what model are you?"',
                ],
                'logprobs' => null,
                'finish_reason' => 'stop',
                'native_finish_reason' => 'stop',
            ],
        ],
        'usage' => [
            'prompt_tokens' => 21,
            'completion_tokens' => 36,
            'total_tokens' => 392,
            'prompt_tokens_details' => [
                'cached_tokens' => 0,
            ],
            'completion_tokens_details' => [
                'reasoning_tokens' => 335,
            ],
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionWithoutId(): array
{
    return [
        'object' => 'chat.completion',
        'created' => 1677652288,
        'model' => 'gpt-3.5-turbo',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => "\n\nHello there, how may I assist you today?",
                ],
                'finish_reason' => 'stop',
            ],
        ],
        'usage' => [
            'prompt_tokens' => 9,
            'completion_tokens' => 12,
            'total_tokens' => 21,
            'prompt_tokens_details' => [
                'cached_tokens' => 5,
            ],
            'completion_tokens_details' => [
                'reasoning_tokens' => 0,
                'accepted_prediction_tokens' => 0,
                'rejected_prediction_tokens' => 0,
            ],
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionWithoutUsage(): array
{
    return [
        'id' => 'chatcmpl-123',
        'object' => 'chat.completion',
        'created' => 1677652288,
        'model' => 'gpt-3.5-turbo',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => "\n\nHello there, how may I assist you today?",
                ],
                'finish_reason' => 'stop',
            ],
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionWithAnnotations(): array
{
    return [
        'id' => 'chatcmpl-123',
        'object' => 'chat.completion',
        'created' => 1677652288,
        'model' => 'gpt-4o-mini-search-preview',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => 'Hello World',
                    'annotations' => [
                        [
                            'type' => 'url_citation',
                            'url_citation' => [
                                'end_index' => 5,
                                'start_index' => 0,
                                'title' => 'Hello',
                                'url' => 'https://example.com',
                            ],
                        ],
                    ],
                ],
                'finish_reason' => 'stop',
            ],
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionWithoutLogprobs(): array
{
    return [
        'id' => 'chatcmpl-123',
        'object' => 'chat.completion',
        'created' => 1677652288,
        'model' => 'gpt-3.5-turbo',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => "\n\nHello there, how may I assist you today?",
                ],
                'finish_reason' => 'stop',
            ],
        ],
        'usage' => [
            'prompt_tokens' => 9,
            'completion_tokens' => 12,
            'total_tokens' => 21,
            'prompt_tokens_details' => [
                'cached_tokens' => 5,
            ],
            'completion_tokens_details' => [
                'reasoning_tokens' => 0,
                'accepted_prediction_tokens' => 0,
                'rejected_prediction_tokens' => 0,
            ],
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionWithLogprobs(): array
{
    return [
        'id' => 'chatcmpl-123',
        'object' => 'chat.completion',
        'created' => 1677652288,
        'model' => 'gpt-3.5-turbo',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => 'Hello!',
                ],
                'logprobs' => [
                    'content' => [
                        [
                            'token' => 'Hello',
                            'logprob' => 0.0,
                            'bytes' => [72, 101, 108, 108, 111],
                            'top_logprobs' => [
                                [
                                    'token' => 'Hello',
                                    'logprob' => 0.0,
                                    'bytes' => [72, 101, 108, 108, 111],
                                ],
                                [
                                    'token' => 'Hi',
                                    'logprob' => -3.5,
                                    'bytes' => [72, 105],
                                ],
                            ],
                        ],
                        [
                            'token' => '!',
                            'logprob' => -0.0005715019651688635,
                            'bytes' => [33],
                            'top_logprobs' => [],
                        ],
                    ],
                    'refusal' => null,
                ],
                'finish_reason' => 'stop',
            ],
        ],
        'usage' => [
            'prompt_tokens' => 18,
            'completion_tokens' => 3,
            'total_tokens' => 21,
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionWithSystemFingerprint(): array
{
    return [
        'id' => 'chatcmpl-123',
        'object' => 'chat.completion',
        'created' => 1677652288,
        'model' => 'gpt-3.5-turbo',
        'system_fingerprint' => 'fp_44709d6fcb',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => "\n\nHello there, how may I assist you today?",
                ],
                'logprobs' => null,
                'finish_reason' => 'stop',
            ],
        ],
        'usage' => [
            'prompt_tokens' => 9,
            'completion_tokens' => 12,
            'total_tokens' => 21,
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionWithServiceTier(): array
{
    return [
        'id' => 'chatcmpl-123',
        'object' => 'chat.completion',
        'created' => 1677652288,
        'model' => 'gpt-3.5-turbo',
        'service_tier' => 'default',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => "\n\nHello there, how may I assist you today?",
                ],
                'logprobs' => null,
                'finish_reason' => 'stop',
            ],
        ],
        'usage' => [
            'prompt_tokens' => 9,
            'completion_tokens' => 12,
            'total_tokens' => 21,
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionWithFunction(): array
{
    return [
        'id' => 'chatcmpl-123',
        'object' => 'chat.completion',
        'created' => 1686689333,
        'model' => 'gpt-3.5-turbo-0613',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => null,
                    'function_call' => [
                        'name' => 'get_current_weather',
                        'arguments' => "{\n  \"location\": \"Boston, MA\"\n}",
                    ],
                ],
                'logprobs' => null,
                'finish_reason' => 'function_call',
            ],
        ],
        'usage' => [
            'prompt_tokens' => 82,
            'completion_tokens' => 18,
            'total_tokens' => 100,
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionWithToolCalls(): array
{
    return [
        'id' => 'chatcmpl-123',
        'object' => 'chat.completion',
        'created' => 1699333252,
        'model' => 'gpt-3.5-turbo-0613',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => null,
                    'tool_calls' => [
                        [
                            'id' => 'call_trlgKnhMpYSC7CFXKw3CceUZ',
                            'type' => 'function',
                            'function' => [
                                'name' => 'get_current_weather',
                                'arguments' => "{\n  \"location\": \"Boston, MA\"\n}",
                            ],
                        ],
                    ],
                ],
                'logprobs' => null,
                'finish_reason' => 'tool_calls',
            ],
        ],
        'usage' => [
            'prompt_tokens' => 71,
            'completion_tokens' => 17,
            'total_tokens' => 88,
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionWithCustomToolCall(): array
{
    return [
        'id' => 'chatcmpl-123',
        'object' => 'chat.completion',
        'created' => 1699333252,
        'model' => 'gpt-5',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => null,
                    'tool_calls' => [
                        [
                            'id' => 'call_Hrb6BWd1ZW8VnnyJFdtR6dsv',
                            'type' => 'custom',
                            'custom' => [
                                'name' => 'code_exec',
                                'input' => 'print("hello world")',
                            ],
                        ],
                    ],
                ],
                'logprobs' => null,
                'finish_reason' => 'tool_calls',
            ],
        ],
        'usage' => [
            'prompt_tokens' => 71,
            'completion_tokens' => 17,
            'total_tokens' => 88,
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionWithToolCallsAndExtraContent(): array
{
    return [
        'id' => 'chatcmpl-123',
        'object' => 'chat.completion',
        'created' => 1699333252,
        'model' => 'gpt-3.5-turbo-0613',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => null,
                    'tool_calls' => [
                        [
                            'id' => 'call_trlgKnhMpYSC7CFXKw3CceUZ',
                            'type' => 'function',
                            'function' => [
                                'name' => 'get_current_weather',
                                'arguments' => "{\n  \"location\": \"Boston, MA\"\n}",
                            ],
                            'extra_content' => [
                                'google' => [
                                    'thought_signature' => 'trlgKnhMpYSC7CFXKw3CceUZ',
                                ],
                            ],
                        ],
                    ],
                ],
                'logprobs' => null,
                'finish_reason' => 'tool_calls',
            ],
        ],
        'usage' => [
            'prompt_tokens' => 71,
            'completion_tokens' => 17,
            'total_tokens' => 88,
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionMessageWithFunctionAndNoContent(): array
{
    return [
        'role' => 'assistant',
        'function_call' => [
            'name' => 'get_current_weather',
            'arguments' => "{\n  \"location\": \"Boston, MA\"\n}",
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionFromVision(): array
{
    return [
        'id' => 'chatcmpl-123',
        'object' => 'chat.completion',
        'created' => 1677652288,
        'model' => 'gpt-4-1106-vision-preview',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => 'The image shows a beautiful, tranquil natural landscape. A wooden boardwalk path stretches',
                ],
                'logprobs' => null,
            ],
        ],
        'usage' => [
            'prompt_tokens' => 1114,
            'completion_tokens' => 16,
            'total_tokens' => 1130,
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompleteAudioModality(): array
{
    return [
        'id' => 'chatcmpl-BrW5kAHkOXIH2zQjz47IF9HrkR0yR',
        'object' => 'chat.completion',
        'created' => 1700000000,
        'model' => 'gpt-4o-audio-preview-2025-06-03',
        'system_fingerprint' => 'fp_1234567890abcdef',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => null,
                    'audio' => [
                        'id' => 'audio_1234567890abcdef',
                        'data' => 'base64-encoded-audio-data',
                        'expires_at' => 1700000000,
                        'transcript' => 'This is a sample transcript of the audio.',
                    ],
                ],
                'logprobs' => null,
                'finish_reason' => 'stop',
            ],
        ],
        'usage' => [
            'prompt_tokens' => 50,
            'completion_tokens' => 0,
            'total_tokens' => 50,
            'prompt_tokens_details' => [
                'cached_tokens' => 0,
                'audio_tokens' => 100,
            ],
            'completion_tokens_details' => [
                'reasoning_tokens' => 0,
                'accepted_prediction_tokens' => 0,
                'rejected_prediction_tokens' => 0,
                'audio_tokens' => 100,
            ],
        ],
    ];
}

/**
 * @return array<string, array<int, array<string, array<string, string>|int|null>>|int|string>
 */
function chatCompletionStreamFirstChunk(): array
{
    return [
        'id' => 'chatcmpl-6wdIE4DsUtqf1srdMTsfkJp0VWZgz',
        'object' => 'chat.completion.chunk',
        'created' => 1679432086,
        'model' => 'gpt-4-0314',
        'choices' => [
            [
                'index' => 0,
                'delta' => [
                    'role' => 'assistant',
                ],
                'finish_reason' => null,
            ],
        ],
    ];
}

/**
 * @return array<string, array<int, array<string, array<string, string>|int|null>>|int|string>
 */
function chatCompletionStreamFirstChunkWithSystemFingerprint(): array
{
    return [
        'id' => 'chatcmpl-6wdIE4DsUtqf1srdMTsfkJp0VWZgz',
        'object' => 'chat.completion.chunk',
        'created' => 1679432086,
        'model' => 'gpt-4-0314',
        'system_fingerprint' => 'fp_44709d6fcb',
        'choices' => [
            [
                'index' => 0,
                'delta' => [
                    'role' => 'assistant',
                ],
                'finish_reason' => null,
            ],
        ],
    ];
}

/**
 * @return array<string, array<int, array<string, array<string, string>|int|null>>|int|string>
 */
function chatCompletionStreamFirstChunkWithServiceTier(): array
{
    return [
        'id' => 'chatcmpl-6wdIE4DsUtqf1srdMTsfkJp0VWZgz',
        'object' => 'chat.completion.chunk',
        'created' => 1679432086,
        'model' => 'gpt-4-0314',
        'service_tier' => 'default',
        'choices' => [
            [
                'index' => 0,
                'delta' => [
                    'role' => 'assistant',
                ],
                'finish_reason' => null,
            ],
        ],
    ];
}

/**
 * @return array<string, array<int, array<string, array<string, string>|int|null>>|int|string>
 */
function chatCompletionStreamFirstChunkWithoutId(): array
{
    return [
        'object' => 'chat.completion.chunk',
        'created' => 1679432086,
        'model' => 'gpt-4-0314',
        'choices' => [
            [
                'index' => 0,
                'delta' => [
                    'role' => 'assistant',
                ],
                'finish_reason' => null,
            ],
        ],
    ];
}

/**
 * A chunk as some third-party providers send it, without object and model.
 *
 * @return array<string, array<int, array<string, array<string, string>|int|null>>|int|string>
 */
function chatCompletionStreamChunkWithoutObjectAndModel(): array
{
    return [
        'id' => 'cha000b2c02@dx198a6451bd69a4b532',
        'created' => 1755136204,
        'choices' => [
            [
                'index' => 0,
                'delta' => [
                    'role' => 'assistant',
                    'content' => 'hello',
                ],
                'finish_reason' => null,
            ],
        ],
    ];
}

/**
 * @return array<string, array<int, array<string, array<string, string>|int|null>>|int|string>
 */
function chatCompletionStreamContentChunk(): array
{
    return [
        'id' => 'chatcmpl-6wdIE4DsUtqf1srdMTsfkJp0VWZgz',
        'object' => 'chat.completion.chunk',
        'created' => 1679432086,
        'model' => 'gpt-4-0314',
        'choices' => [
            [
                'index' => 0,
                'delta' => [
                    'content' => 'Hello',
                ],
                'finish_reason' => null,
            ],
        ],
    ];
}

/**
 * @return array{sources: array<int, array<string, mixed>>}
 */
function chatCompletionStreamSourcesChunk(): array
{
    return [
        'sources' => [
            [
                'source' => [
                    'id' => '48f6bceb-8f24-42b2-b144-df627b8bae17',
                    'name' => 'Documents',
                    'type' => 'collection',
                ],
                'document' => ['document details...'],
                'metadata' => [
                    [
                        'name' => 'usage-rag.en.md',
                        'source' => 'usage-rag.en.md',
                    ],
                ],
            ],
        ],
    ];
}

/**
 * @return array<string, int[]|int|string>
 */
function chatCompletionStreamUsageChunk(): array
{
    return [
        'id' => 'chatcmpl-6wdIE4DsUtqf1srdMTsfkJp0VWZgz',
        'object' => 'chat.completion.chunk',
        'created' => 1679432086,
        'model' => 'gpt-4-0314',
        'choices' => [],
        'usage' => [
            'prompt_tokens' => 9,
            'completion_tokens' => 12,
            'total_tokens' => 21,
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionStreamFunctionCallChunk(): array
{
    return [
        'id' => 'chatcmpl-6wdIE4DsUtqf1srdMTsfkJp0VWZgz',
        'object' => 'chat.completion.chunk',
        'created' => 1679432086,
        'model' => 'gpt-4-0314',
        'choices' => [
            [
                'index' => 0,
                'delta' => [
                    'content' => null,
                    'function_call' => [
                        'name' => 'get_current_weather',
                        'arguments' => '',
                    ],
                ],
                'finish_reason' => null,
            ],
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionStreamToolCallsChunk(): array
{
    return [
        'id' => 'chatcmpl-6wdIE4DsUtqf1srdMTsfkJp0VWZgz',
        'object' => 'chat.completion.chunk',
        'created' => 1679432086,
        'model' => 'gpt-4-0314',
        'choices' => [
            [
                'index' => 0,
                'delta' => [
                    'tool_calls' => [
                        [
                            'index' => 0,
                            'id' => 'call_trlgKnhMpYSC7CFXKw3CceUZ',
                            'type' => 'function',
                            'function' => [
                                'name' => 'get_current_weather',
                                'arguments' => '',
                            ],
                        ],
                    ],
                ],
                'finish_reason' => null,
            ],
        ],
    ];
}

/**
 * @return array<string, array<int, array<string, array<string, string>|int>>|int|string>
 */
function chatCompletionStreamVisionContentChunk(): array
{
    return [
        'id' => 'chatcmpl-6wdIE4DsUtqf1srdMTsfkJp0VWZgz',
        'object' => 'chat.completion.chunk',
        'created' => 1679432086,
        'model' => 'gpt-4-1106-vision-preview',
        'choices' => [
            [
                'index' => 0,
                'delta' => [
                    'content' => 'This',
                ],
            ],
        ],
    ];
}

/**
 * @return array<string, array<int, array<string, array<string, string>|int|null>>|int|string>
 */
function chatCompletionStreamReasoningChunk(): array
{
    return [
        'id' => 'chatcmpl-123',
        'object' => 'chat.completion.chunk',
        'created' => 1677652288,
        'model' => 'deepseek-reasoner',
        'choices' => [
            [
                'index' => 0,
                'delta' => [
                    'reasoning' => 'Hello world',
                ],
                'finish_reason' => null,
            ],
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function chatCompletionReasoningContent(): array
{
    return [
        'id' => 'chatcmpl-123',
        'object' => 'chat.completion',
        'created' => 1677652288,
        'model' => 'deepseek-reasoner',
        'choices' => [
            [
                'index' => 0,
                'message' => [
                    'role' => 'assistant',
                    'content' => null,
                    'reasoning_content' => 'Hello world',
                ],
                'logprobs' => null,
                'finish_reason' => 'stop',
            ],
        ],
        'usage' => [
            'prompt_tokens' => 9,
            'completion_tokens' => 12,
            'total_tokens' => 21,
            'prompt_tokens_details' => [
                'cached_tokens' => 5,
            ],
            'completion_tokens_details' => [
                'reasoning_tokens' => 12,
                'accepted_prediction_tokens' => 0,
                'rejected_prediction_tokens' => 0,
            ],
        ],
    ];
}

/**
 * @return resource
 */
function chatCompletionStream()
{
    return fopen(__DIR__.'/Streams/ChatCompletionCreate.txt', 'r');
}

/**
 * @return resource
 */
function chatCompletionStreamPing()
{
    return fopen(__DIR__.'/Streams/ChatCompletionPing.txt', 'r');
}

/**
 * @return resource
 */
function chatCompletionStreamKeepAlive()
{
    return fopen(__DIR__.'/Streams/ChatCompletionKeepAlive.txt', 'r');
}

/**
 * @return resource
 */
function chatCompletionStreamError()
{
    return fopen(__DIR__.'/Streams/ChatCompletionCreateError.txt', 'r');
}
