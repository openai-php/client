<?php

/**
 * @return array<string, mixed>
 */
function createResponseResource(): array
{
    return [
        'id' => 'resp_67ccf18ef5fc8190b16dbee19bc54e5f087bb177ab789d5c',
        'background' => null,
        'object' => 'response',
        'created_at' => 1741484430,
        'completed_at' => 1741484431,
        'status' => 'completed',
        'error' => null,
        'incomplete_details' => null,
        'instructions' => null,
        'max_tool_calls' => null,
        'max_output_tokens' => null,
        'metadata' => [],
        'model' => 'gpt-4o-2024-08-06',
        'output' => [
            outputAnnotationMessage(),
            outputWebSearchToolCall(),
            outputFileSearchToolCall(),
            outputComputerToolCall(),
            outputReasoning(),
            outputCodeInterpreterToolCall(),
            outputApplyPatchToolCall(),
        ],
        'parallel_tool_calls' => true,
        'previous_response_id' => null,
        'conversation' => null,
        'prompt' => null,
        'prompt_cache_key' => null,
        'safety_identifier' => null,
        'service_tier' => null,
        'reasoning' => [
            'effort' => null,
            'generate_summary' => null,
            'summary' => null,
        ],
        'store' => true,
        'temperature' => 1.0,
        'text' => [
            'format' => [
                'type' => 'text',
            ],
        ],
        'tool_choice' => 'auto',
        'tools' => [
            toolWebSearchPreview(),
            toolFileSearch(),
            toolImageGeneration(),
            toolRemoteMcp(),
            toolConnectorMcp(),
            toolApplyPatch(),
        ],
        'top_logprobs' => null,
        'top_p' => 1.0,
        'truncation' => 'disabled',
        'usage' => [
            'input_tokens' => 328,
            'input_tokens_details' => [
                'cached_tokens' => 0,
                'cache_write_tokens' => 128,
            ],
            'output_tokens' => 356,
            'output_tokens_details' => [
                'reasoning_tokens' => 0,
            ],
            'total_tokens' => 684,
        ],
        'user' => null,
        'verbosity' => null,
    ];
}

function createResponseStoredPromptResource(): array
{
    return [
        'id' => 'resp_67ccf18ef5fc8190b16dbee19bc54e5f087bb177ab789d5c',
        'object' => 'response',
        'created_at' => 1741484430,
        'status' => 'completed',
        'error' => null,
        'incomplete_details' => null,
        'instructions' => [
            [
                'type' => 'message',
                'content' => [
                    [
                        'type' => 'input_text',
                        'text' => 'What is the weather in Tampa?',
                    ],
                ],
                'role' => 'system',
            ],
        ],
        'max_output_tokens' => null,
        'model' => 'gpt-4.1-nano-2025-04-14',
        'output' => [
            outputBasicMessage(),
        ],
        'outputText' => 'The weather in Tampa is sunny with a high of 85°F.',
        'prompt' => [
            'id' => 'prompt_67ccf18ef5fc8190b16dbee19bc54e5f087bb177ab789d5c',
            'variables' => [
                'city' => [
                    'type' => 'input_text',
                    'text' => 'Tampa',
                ],
            ],
            'version' => '1',
        ],
        'parallel_tool_calls' => true,
        'previous_response_id' => null,
        'reasoning' => [
            'effort' => null,
            'generate_summary' => null,
        ],
        'store' => true,
        'temperature' => 1.0,
        'text' => [
            'format' => [
                'type' => 'text',
            ],
        ],
        'tool_choice' => 'auto',
        'tools' => [],
        'top_p' => 1.0,
        'truncation' => 'disabled',
        'usage' => [
            'input_tokens' => 328,
            'input_tokens_details' => [
                'cached_tokens' => 0,
            ],
            'output_tokens' => 356,
            'output_tokens_details' => [
                'reasoning_tokens' => 0,
            ],
            'total_tokens' => 684,
        ],
        'user' => null,
    ];
}

/**
 * @return array<string, mixed>
 */
function retrieveResponseResource(): array
{
    return [
        'id' => 'resp_67ccf18ef5fc8190b16dbee19bc54e5f087bb177ab789d5c',
        'background' => null,
        'object' => 'response',
        'created_at' => 1741484430,
        'completed_at' => 1741484431,
        'status' => 'completed',
        'error' => null,
        'incomplete_details' => null,
        'instructions' => null,
        'max_tool_calls' => null,
        'max_output_tokens' => null,
        'metadata' => [],
        'model' => 'gpt-4o-2024-08-06',
        'output' => [
            outputWebSearchToolCall(),
            outputAnnotationMessage(),
        ],
        'output_text' => 'As of today, March 9, 2025, one notable positive news story...',
        'parallel_tool_calls' => true,
        'previous_response_id' => null,
        'conversation' => null,
        'prompt' => null,
        'prompt_cache_key' => null,
        'safety_identifier' => null,
        'service_tier' => null,
        'reasoning' => [
            'effort' => null,
            'generate_summary' => null,
            'summary' => null,
        ],
        'store' => true,
        'temperature' => 1.0,
        'text' => [
            'format' => [
                'type' => 'text',
            ],
        ],
        'tool_choice' => 'auto',
        'tools' => [
            toolWebSearchPreview(),
            toolFileSearch(),
            toolImageGeneration(),
            toolRemoteMcp(),
            toolConnectorMcp(),
        ],
        'top_logprobs' => null,
        'top_p' => 1.0,
        'truncation' => 'disabled',
        'usage' => [
            'input_tokens' => 328,
            'input_tokens_details' => [
                'cached_tokens' => 0,
            ],
            'output_tokens' => 356,
            'output_tokens_details' => [
                'reasoning_tokens' => 0,
            ],
            'total_tokens' => 684,
        ],
        'user' => null,
        'verbosity' => null,
    ];
}

/**
 * @return array<string, mixed>
 */
function listInputItemsResource(): array
{
    return [
        'object' => 'list',
        'data' => [
            inputMessage(),
            localShellCallOutputItem(),
            outputBasicMessage(),
            outputAnnotationMessage(),
            outputMessageOnlyRefusal(),
            outputAnnotationMessage(),
            outputWebSearchToolCall(),
            outputFileSearchToolCall(),
            outputComputerToolCall(),
            outputReasoning(),
            outputCodeInterpreterToolCall(),
            outputLocalShellCall(),
            outputCustomToolCall(),
            outputProgram(),
            outputProgramOutput(),
            functionToolCallOutputItem(),
            customToolCallOutputItem(),
            outputApplyPatchToolCall(),
            applyPatchToolCallOutputItem(),
        ],
        'first_id' => 'msg_67ccf190ca3881909d433c50b1f6357e087bb177ab789d5c',
        'last_id' => 'msg_67ccf190ca3881909d433c50b1f6357e087bb177ab789d5c',
        'has_more' => false,
    ];
}

/**
 * @return array<string, mixed>
 */
function compactedResponseResource(): array
{
    return [
        'id' => 'resp_001',
        'object' => 'response.compaction',
        'created_at' => 1764967971,
        'output' => [
            [
                'content' => [
                    [
                        'text' => 'Create a simple landing page for a dog petting cafe.',
                        'type' => 'input_text',
                    ],
                ],
                'id' => 'msg_000',
                'role' => 'user',
                'status' => 'completed',
                'type' => 'message',
            ],
            [
                'id' => 'cmp_001',
                'encrypted_content' => 'gAAAAABpM0Yj-...=',
                'type' => 'compaction',
                'created_by' => null,
            ],
        ],
        'usage' => [
            'input_tokens' => 139,
            'input_tokens_details' => [
                'cached_tokens' => 0,
            ],
            'output_tokens' => 438,
            'output_tokens_details' => [
                'reasoning_tokens' => 64,
            ],
            'total_tokens' => 577,
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function inputTokenCountResource(): array
{
    return [
        'object' => 'response.input_tokens',
        'input_tokens' => 11,
    ];
}

/**
 * @return array<string, bool|string>
 */
function deleteResponseResource(): array
{
    return [
        'id' => 'resp_67ccf18ef5fc8190b16dbee19bc54e5f087bb177ab789d5c',
        'object' => 'response.deleted',
        'deleted' => true,
    ];
}

/**
 * @return array<string, mixed>
 */
function inputMessage(): array
{
    return [
        'content' => [
            [
                'text' => 'What was a positive news story from today?',
                'type' => 'input_text',
            ],
        ],
        'id' => 'msg_67ccf190ca3881909d433c50b1f6357e087bb177ab789d5c',
        'role' => 'user',
        'status' => 'completed',
        'type' => 'message',
    ];
}

/**
 * @return array<string, mixed>
 */
function localShellCallOutputItem(): array
{
    return [
        'type' => 'local_shell_call_output',
        'id' => 'lco_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'output' => 'hello',
        'status' => 'completed',
    ];
}

/**
 * @return array<string, mixed>
 */
function customToolCallOutputItem(): array
{
    return [
        'type' => 'custom_tool_call_output',
        'call_id' => 'call_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'id' => 'cto_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'output' => 'custom-output',
        'caller' => [
            'type' => 'program',
            'caller_id' => 'call_prog_123',
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function customToolCallOutputItemWithStructuredOutput(): array
{
    return [
        'type' => 'custom_tool_call_output',
        'call_id' => 'call_screenshot_123',
        'id' => 'cto_123',
        'output' => [
            [
                'text' => 'Screenshot of the page.',
                'type' => 'input_text',
            ],
            [
                'type' => 'input_image',
                'detail' => 'auto',
                'file_id' => 'file_123',
            ],
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function functionToolCallOutputItem(): array
{
    return [
        'call_id' => 'call_inventory_123',
        'id' => 'fco_123',
        'output' => '{"sku":"sku_123","available_units":42}',
        'type' => 'function_call_output',
        'status' => 'completed',
        'caller' => [
            'type' => 'program',
            'caller_id' => 'call_prog_123',
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function functionToolCallOutputItemWithStructuredOutput(): array
{
    return [
        'call_id' => 'call_inventory_123',
        'id' => 'fco_123',
        'output' => [
            [
                'text' => 'Inventory report attached.',
                'type' => 'input_text',
            ],
            [
                'type' => 'input_image',
                'detail' => 'auto',
                'image_url' => 'https://example.com/inventory.png',
            ],
            [
                'type' => 'input_file',
                'file_id' => 'file_123',
                'filename' => 'inventory.pdf',
                'detail' => 'high',
            ],
            [
                'type' => 'input_audio',
                'file_id' => 'file_456',
                'format' => [
                    'type' => 'audio/pcm',
                    'sample_rate' => 24000,
                ],
            ],
        ],
        'type' => 'function_call_output',
        'status' => 'completed',
    ];
}

/**
 * @return array<string, mixed>
 */
function applyPatchToolCallOutputItem(): array
{
    return [
        'id' => 'apco_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'call_id' => 'call_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'status' => 'failed',
        'type' => 'apply_patch_call_output',
        'caller' => [
            'caller_id' => 'prog_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
            'type' => 'program',
        ],
        'created_by' => 'prog_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'output' => 'Could not apply patch: invalid context.',
    ];
}

/**
 * @return array<string, mixed>
 */
function mcpApprovalResponseItem(): array
{
    return [
        'type' => 'mcp_approval_response',
        'id' => 'mar_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'approval_request_id' => 'apr_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'approve' => true,
        'reason' => null,
    ];
}

/**
 * @return array<string, mixed>
 */
function InputMessageContentInputFileItem(): array
{
    return [
        'type' => 'input_file',
        'file_data' => 'data:application/pdf;base64,JVBERi0xLjUKJY8KMTgxIDAgb2JqCjw8IC9GaWx0ZXIgL0ZsYXRlRGVjb2RlIC9MZW5ndGggMT...',
        'file_id' => 'file_0d1b41da7cb4903a0069235a5089408196a847a8f3e7b4fb1c',
        'filename' => 'file.pdf',
    ];
}

/**
 * @return array<string, mixed>
 */
function InputMessageContentInputFileItemMissingOrNull(): array
{
    return [
        'type' => 'input_file',
        'file_id' => null,
        'filename' => 'file.pdf',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputFileSearchToolCall(): array
{
    return [
        'id' => 'fs_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'queries' => [
            'map',
            'kansas',
        ],
        'status' => 'completed',
        'type' => 'file_search_call',
        'results' => [
            [
                'attributes' => [
                    'foo' => 'bar',
                ],
                'file_id' => 'file_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
                'filename' => 'kansas_map.geojson',
                'score' => 0.98882,
                'text' => 'Map of Kansas',
            ],
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function outputMcpApprovalRequest(): array
{
    return [
        'id' => 'fs_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'server_label' => 'server-name',
        'type' => 'mcp_approval_request',
        'arguments' => '',
        'name' => 'Name',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputMcpCall(): array
{
    return [
        'id' => 'fs_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'server_label' => 'server-name',
        'type' => 'mcp_call',
        'arguments' => '',
        'name' => 'Name',
        'approval_request_id' => null,
        'error' => null,
        'output' => null,
    ];
}

/**
 * @return array<string, mixed>
 */
function outputMcpErrorCallObject(): array
{
    return [
        'id' => 'mcp_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'type' => 'mcp_call',
        'approval_request_id' => null,
        'arguments' => json_encode(['topk' => 50]),
        'error' => [
            'type' => 'http_error',
            'code' => 401,
            'message' => 'Unauthorized',
        ],
        'name' => 'list_recent_files',
        'output' => null,
        'server_label' => 'Dropbox',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputMcpErrorCallString(): array
{
    return [
        'id' => 'mcp_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'type' => 'mcp_call',
        'approval_request_id' => null,
        'arguments' => json_encode(['topk' => 50]),
        'error' => 'Missing or invalid authorization token.',
        'name' => 'list_recent_files',
        'output' => null,
        'server_label' => 'Dropbox',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputMcpListTools(): array
{
    return [
        'id' => 'fs_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'server_label' => 'server-name',
        'type' => 'mcp_list_tools',
        'tools' => [],
    ];
}

/**
 * @return array<string, mixed>
 */
function outputMcpErrorCallToolExecution(): array
{
    return [
        'id' => 'mcp_68ae0539ede081a096e9cc4526aadc8200b5e200d643ebad',
        'type' => 'mcp_call',
        'approval_request_id' => null,
        'arguments' => '{"value":"test"}',
        'error' => [
            'type' => 'mcp_tool_execution_error',
            'content' => [
                [
                    'type' => 'text',
                    'text' => '[POST] "undefined": <no response> Invalid URL: undefined',
                    'annotations' => null,
                    'meta' => null,
                ],
            ],
        ],
        'name' => 'deploy-html',
        'output' => null,
        'server_label' => 'deploy-html',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputComputerToolCall(): array
{
    return [
        'type' => 'computer_call',
        'call_id' => 'call_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'id' => 'cu_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'actions' => [
            [
                'button' => 'left',
                'type' => 'click',
                'x' => 117,
                'y' => 123,
            ],
        ],
        'pending_safety_checks' => [
            [
                'code' => 'malicious_instructions',
                'id' => 'cu_sc_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
                'message' => 'Safety check message',
            ],
        ],
        'status' => 'completed',
    ];
}

/**
 * @return array<string, mixed>
 */
function computerToolCallOutputItem(): array
{
    return [
        'call_id' => 'call_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'id' => 'cuo_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'output' => [
            'type' => 'computer_screenshot',
            'image_url' => 'data:image/png;base64,iVBORw0KGgo=',
            'detail' => 'auto',
        ],
        'type' => 'computer_call_output',
        'acknowledged_safety_checks' => [
            [
                'code' => 'malicious_instructions',
                'id' => 'cu_sc_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
                'message' => 'Safety check message',
            ],
        ],
        'status' => 'completed',
        'current_url' => 'https://example.com',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputWebSearchToolCall(): array
{
    return [
        'id' => 'ws_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'status' => 'completed',
        'type' => 'web_search_call',
        'action' => [
            'type' => 'search',
            'sources' => [
                ['type' => 'url', 'url' => 'https://example.com/news/positive-story'],
                ['type' => 'url', 'url' => 'https://another.example.com/related-article'],
            ],
            'query' => 'what was a positive news story from today?',
        ],
        'results' => [
            [
                'type' => 'image_result',
                'image_url' => 'https://example.com/images/positive-story.jpg',
                'thumbnail_url' => 'https://example.com/images/positive-story-thumbnail.jpg',
                'source_website_url' => 'https://example.com/news/positive-story',
                'caption' => 'A positive news story',
            ],
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function outputReasoning(): array
{
    return [
        'id' => 'rs_67ccf190ca3881909d433c50b1f6357e087bb177ab789d5c',
        'summary' => [
            [
                'text' => 'A summary of the reasoning process.',
                'type' => 'summary_text',
            ],
        ],
        'type' => 'reasoning',
        'encrypted_content' => 'aabbccddeeff',
        'status' => 'completed',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputBasicMessage(): array
{
    return [
        'content' => [
            [
                'annotations' => [],
                'text' => 'This is a basic message.',
                'type' => 'output_text',
            ],
        ],
        'id' => 'msg_67ccf190ca3881909d433c50b1f6357e087bb177ab789d5c',
        'role' => 'assistant',
        'status' => 'completed',
        'type' => 'message',
        'phase' => null,
    ];
}

/**
 * @return array<string, mixed>
 */
function outputBasicMessageWithPhase(): array
{
    return [
        'content' => [
            [
                'annotations' => [],
                'text' => 'This is the final answer.',
                'type' => 'output_text',
            ],
        ],
        'id' => 'msg_67ccf190ca3881909d433c50b1f6357e087bb177ab789d5c',
        'role' => 'assistant',
        'status' => 'completed',
        'type' => 'message',
        'phase' => 'final_answer',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputCodeInterpreterToolCall(): array
{
    return [
        'code' => 'print("Hello, World!")',
        'id' => 'ci_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'outputs' => [
            [
                'type' => 'logs',
                'logs' => 'Execution started.',
            ],
            [
                'type' => 'files',
                'files' => [
                    [
                        'file_id' => 'file_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
                        'mime_type' => 'text/plain',
                    ],
                ],
            ],
        ],
        'status' => 'completed',
        'type' => 'code_interpreter_call',
        'container_id' => 'container_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputAnnotationMessage(): array
{
    return [
        'content' => [
            [
                'annotations' => [
                    [
                        'end_index' => 557,
                        'start_index' => 442,
                        'title' => '...',
                        'type' => 'url_citation',
                        'url' => 'https://.../?utm_source=chatgpt.com',
                    ],
                    [
                        'end_index' => 1077,
                        'start_index' => 962,
                        'title' => '...',
                        'type' => 'url_citation',
                        'url' => 'https://.../?utm_source=chatgpt.com',
                    ],
                    [
                        'end_index' => 1451,
                        'start_index' => 1336,
                        'title' => '...',
                        'type' => 'url_citation',
                        'url' => 'https://.../?utm_source=chatgpt.com',
                    ],
                    [
                        'file_id' => 'file-8aTRXYAhp5PbDF5R5P9Rky',
                        'filename' => 'document.pdf',
                        'index' => 138,
                        'type' => 'file_citation',
                    ],
                    [
                        'file_id' => 'file-9cPRXMKyn1BmDT1K9J8Xxa',
                        'filename' => 'example-file.md',
                        'index' => 294,
                        'type' => 'file_citation',
                    ],
                    [
                        'file_id' => 'cfile_15vdn2c43dec8191afde1f1fc40avec6',
                        'filename' => 'image.png',
                        'type' => 'container_file_citation',
                        'container_id' => 'cntr_61vcf2b258d88128b3fc109db6fv61e406ebfd5bc0cbcbce',
                        'start_index' => 133,
                        'end_index' => 166,
                    ],
                ],
                'text' => 'As of today, March 9, 2025, one notable positive news story...',
                'type' => 'output_text',
            ],
            [
                'refusal' => 'The assistant refused to answer.',
                'type' => 'refusal',
            ],
        ],
        'id' => 'msg_67ccf190ca3881909d433c50b1f6357e087bb177ab789d5c',
        'role' => 'assistant',
        'status' => 'completed',
        'type' => 'message',
        'phase' => null,
    ];
}

/**
 * @return array<string, mixed>
 */
function outputMessageOnlyRefusal(): array
{
    return [
        'content' => [
            [
                'refusal' => 'The assistant refused to answer.',
                'type' => 'refusal',
            ],
        ],
        'id' => 'msg_67ccf190ca3881909d433c50b1f6357e087bb177ab789d5c',
        'role' => 'assistant',
        'status' => 'completed',
        'type' => 'message',
        'phase' => null,
    ];
}

/**
 * @return array<string, mixed>
 */
function outputLocalShellCall(): array
{
    return [
        'type' => 'local_shell_call',
        'call_id' => 'call_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'id' => 'lc_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'action' => [
            'command' => ['echo', 'hello'],
            'env' => ['FOO=bar'],
            'type' => 'exec',
            'timeout_ms' => 1000,
            'user' => 'www-data',
            'working_directory' => '/var/www',
        ],
        'status' => 'completed',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputCustomToolCall(): array
{
    return [
        'type' => 'custom_tool_call',
        'call_id' => 'call_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'input' => 'ls -l',
        'name' => 'my_custom_tool',
        'id' => 'ct_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'caller' => [
            'type' => 'program',
            'caller_id' => 'call_prog_123',
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function outputProgram(): array
{
    return [
        'type' => 'program',
        'id' => 'prog_123',
        'call_id' => 'call_prog_123',
        'code' => "const [stock, demand] = await Promise.all([tools.get_inventory({ sku: 'sku_123' }), tools.get_demand({ sku: 'sku_123' })]); text(JSON.stringify({ sku: stock.sku, available_units: stock.available_units, requested_units: demand.requested_units, shortage_units: Math.max(demand.requested_units - stock.available_units, 0) }));",
        'fingerprint' => 'opaque_replay_state',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputFunctionToolCallFromProgram(): array
{
    return [
        'arguments' => '{"sku":"sku_123"}',
        'call_id' => 'call_inventory_123',
        'name' => 'get_inventory',
        'type' => 'function_call',
        'id' => 'fc_123',
        'caller' => [
            'type' => 'program',
            'caller_id' => 'call_prog_123',
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function outputProgramOutput(): array
{
    return [
        'type' => 'program_output',
        'id' => 'prog_out_123',
        'call_id' => 'call_prog_123',
        'result' => '{"sku":"sku_123","available_units":42,"requested_units":31,"shortage_units":0}',
        'status' => 'completed',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputClockCall(): array
{
    return [
        'type' => 'clock_call',
        'id' => 'cc_123',
        'call_id' => 'call_clock_123',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputClockCallOutput(): array
{
    return [
        'type' => 'clock_call_output',
        'id' => 'cco_123',
        'call_id' => 'call_clock_123',
        'output' => '2026-12-24T05:30:00Z',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputReasoningDeadline(): array
{
    return [
        'type' => 'reasoning_deadline',
        'id' => 'rd_123',
        'deadline' => '2026-12-25T05:30:00Z',
        'reason' => 'activated',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputCurrentTimeReminder(): array
{
    return [
        'type' => 'current_time_reminder',
        'id' => 'ctr_123',
        'current_time' => '2026-12-24T05:30:00Z',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputVideoMetadataCall(): array
{
    return [
        'type' => 'video_metadata_call',
        'id' => 'vmc_123',
        'call_id' => 'call_meta',
        'execution' => 'client',
        'video_id' => 'checkout',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputVideoMetadataCallOutput(): array
{
    return [
        'type' => 'video_metadata_call_output',
        'id' => 'vmco_123',
        'call_id' => 'call_meta',
        'execution' => 'client',
        'output' => [
            'duration_seconds' => 12.5,
            'width' => 1920,
            'height' => 1080,
            'has_audio' => true,
            'source_fps' => 29.97,
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function outputVideoReadCall(): array
{
    return [
        'type' => 'video_read_call',
        'id' => 'vrc_123',
        'call_id' => 'call_123',
        'status' => 'completed',
        'execution' => 'server',
        'file_id' => 'file-abc123',
        'start_seconds' => 1.5,
        'end_seconds' => 3.25,
        'modalities' => ['frames', 'audio'],
        'frames' => [
            'fps' => 2.5,
            'size' => ['width' => 768, 'height' => 432],
            'crop' => ['width' => 960, 'height' => 540, 'x' => 100, 'y' => 0],
        ],
        'compression' => 0.05,
    ];
}

/**
 * @return array<string, mixed>
 */
function outputVideoReadCallOutput(): array
{
    return [
        'type' => 'video_read_call_output',
        'id' => 'vrco_123',
        'call_id' => 'call_123',
        'execution' => 'server',
        'status' => 'completed',
        'output' => [
            'frames' => [
                ['timestamp_seconds' => 1.5],
                ['timestamp_seconds' => 1.9, 'image_url' => 'data:image/jpeg;base64,/9j/4AAQ'],
            ],
            'audio' => ['start_seconds' => 1.5, 'audio_url' => 'data:audio/wav;base64,UklGRg=='],
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function toolVideoRead(): array
{
    return [
        'type' => 'video_read',
        'execution' => 'server',
    ];
}

/**
 * @return array<string, mixed>
 */
function inputMessageWithMedia(): array
{
    return [
        'content' => [
            ['type' => 'input_video_reference', 'execution' => 'server', 'file_id' => 'file-abc123'],
            ['type' => 'input_audio', 'file_id' => 'file-def456', 'format' => ['type' => 'audio/pcm', 'sample_rate' => 24000]],
            ['type' => 'input_text', 'text' => 'Where did each shot land?'],
        ],
        'id' => 'msg_123',
        'role' => 'user',
        'status' => 'completed',
        'type' => 'message',
    ];
}

/**
 * @return array<string, mixed>
 */
function toolClock(): array
{
    return [
        'type' => 'clock',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputApplyPatchToolCall(): array
{
    return [
        'id' => 'apc_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'call_id' => 'call_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'operation' => [
            'type' => 'update_file',
            'diff' => "@@\n-old line\n+new line",
            'path' => 'src/Example.php',
        ],
        'status' => 'completed',
        'type' => 'apply_patch_call',
        'caller' => [
            'type' => 'direct',
        ],
        'created_by' => 'user_123',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputFunctionToolCall(): array
{
    return [
        'arguments' => '{"customer_id":"CUST-12345"}',
        'call_id' => 'call_abc123',
        'name' => 'list_open_orders',
        'namespace' => 'crm',
        'type' => 'function_call',
        'id' => 'fc_abc123',
        'status' => 'completed',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputImageGenerationToolCall(): array
{
    return [
        'id' => 'ig_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'result' => 'iVBORw0KGgoAAAAN...',
        'status' => 'completed',
        'type' => 'image_generation_call',
        'action' => 'generate',
        'background' => 'opaque',
        'output_format' => 'webp',
        'quality' => 'high',
        'revised_prompt' => 'This is a revised prompt.',
        'size' => '1536x1024',
    ];
}

/**
 * @return array<string, mixed>
 */
function toolWebSearchPreview(): array
{
    return [
        'type' => 'web_search_preview',
        'search_context_size' => 'medium',
        'user_location' => [
            'type' => 'approximate',
            'city' => 'San Francisco',
            'country' => 'US',
            'region' => 'California',
            'timezone' => 'America/Los_Angeles',
        ],
        'search_content_types' => ['image', 'text'],
        'image_settings' => [
            'max_results' => 3,
            'caption' => true,
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function toolImageGeneration(): array
{
    return [
        'type' => 'image_generation',
        'background' => 'transparent',
        'input_image_mask' => null,
        'model' => 'gpt-image-1',
        'moderation' => 'auto',
        'output_compression' => 100,
        'output_format' => 'png',
        'partial_images' => 0,
        'quality' => 'auto',
        'size' => 'auto',
    ];
}

/**
 * @return array<string, mixed>
 */
function toolRemoteMcp(): array
{
    return [
        'type' => 'mcp',
        'server_label' => 'My test MCP server',
        'server_url' => 'https://server.example.com/mcp',
        'require_approval' => null,
        'allowed_tools' => null,
        'headers' => null,
        'connector_id' => null,
        'authorization' => null,
        'server_description' => null,
        'allowed_callers' => ['direct', 'programmatic'],
    ];
}

/**
 * @return array<string, mixed>
 */
function toolRemoveMcpRequireApproval(): array
{
    return [
        'type' => 'mcp',
        'server_label' => 'My test MCP server',
        'server_url' => 'https://server.example.com/mcp',
        'require_approval' => [
            'never' => [
                'read_only' => null,
                'tool_names' => ['ask_question', 'read_wiki_structure'],
            ],
            'always' => null,
        ],
        'allowed_tools' => null,
        'headers' => null,
        'server_description' => null,
    ];
}

/**
 * @return array<string, mixed>
 */
function toolConnectorMcp(): array
{
    return [
        'type' => 'mcp',
        'server_label' => 'Dropbox',
        'server_url' => null,
        'require_approval' => 'never',
        'allowed_tools' => null,
        'headers' => null,
        'connector_id' => 'connector_dropbox',
        'authorization' => '<redacted>',
        'server_description' => null,
    ];
}

/**
 * @return array<string, mixed>
 */
function toolFileSearch(): array
{
    return [
        'type' => 'file_search',
        'vector_store_ids' => [
            'vector_store_id_1',
            'vector_store_id_2',
        ],
        'filters' => [
            'key' => 'search-term',
            'type' => 'eq',
            'value' => 'search-term-value',
        ],
        'max_num_results' => 5,
        'ranking_options' => [
            'ranker' => 'bm25',
            'score_threshold' => 0.5,
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function toolFileSearchNestedFilters(): array
{
    return [
        'type' => 'file_search',
        'filters' => [
            'type' => 'and',
            'filters' => [
                [
                    'type' => 'and',
                    'filters' => [
                        [
                            'type' => 'ne',
                            'key' => 'state',
                            'value' => 'ks',
                        ],
                        [
                            'type' => 'ne',
                            'key' => 'state',
                            'value' => 'mo',
                        ],
                    ],
                ],
            ],
        ],
        'max_num_results' => 5,
        'ranking_options' => [
            'ranker' => 'auto',
            'score_threshold' => 0.1,
        ],
        'vector_store_ids' => [
            'vector_store_id_1',
            'vector_store_id_2',
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function toolCustom(): array
{
    return [
        'name' => 'my_custom_tool',
        'type' => 'custom',
        'defer_loading' => false,
        'description' => 'A custom tool.',
        'format' => [
            'type' => 'text',
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function toolFunctionProgrammatic(): array
{
    return [
        'name' => 'get_inventory',
        'parameters' => [
            'type' => 'object',
            'properties' => [
                'sku' => ['type' => 'string'],
            ],
            'required' => ['sku'],
            'additionalProperties' => false,
        ],
        'strict' => true,
        'type' => 'function',
        'description' => 'Return the inventory for a SKU.',
        'allowed_callers' => ['programmatic'],
        'output_schema' => [
            'type' => 'object',
            'properties' => [
                'sku' => ['type' => 'string'],
                'available_units' => ['type' => 'number'],
            ],
            'required' => ['sku', 'available_units'],
            'additionalProperties' => false,
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function toolProgrammaticToolCalling(): array
{
    return [
        'type' => 'programmatic_tool_calling',
    ];
}

/**
 * @return array<string, mixed>
 */
function toolApplyPatch(): array
{
    return [
        'type' => 'apply_patch',
        'allowed_callers' => [
            'direct',
            'programmatic',
        ],
    ];
}

/**
 * @return array<string, mixed>
 */
function toolLocalShell(): array
{
    return [
        'type' => 'local_shell',
    ];
}

/**
 * @return array<string, mixed>
 */
function toolNamespace(): array
{
    return [
        'description' => 'A namespace of tools.',
        'name' => 'my_namespace',
        'tools' => [],
        'type' => 'namespace',
    ];
}

/**
 * @return array<string, mixed>
 */
function toolToolSearch(): array
{
    return [
        'type' => 'tool_search',
        'description' => 'A tool for searching tools.',
        'execution' => 'server',
        'parameters' => [],
    ];
}

/**
 * @return array<string, mixed>
 */
function outputToolSearchCall(): array
{
    return [
        'id' => 'tsc_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'arguments' => [],
        'call_id' => 'call_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'execution' => 'server',
        'status' => 'completed',
        'type' => 'tool_search_call',
        'created_by' => 'user_123',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputToolSearchOutput(): array
{
    return [
        'id' => 'tso_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'call_id' => 'call_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'execution' => 'server',
        'status' => 'completed',
        'tools' => [
            [
                'type' => 'web_search',
                'search_context_size' => 'low',
                'user_location' => null,
            ],
        ],
        'type' => 'tool_search_output',
        'created_by' => 'user_123',
    ];
}

/**
 * @return array<string, mixed>
 */
function outputCompaction(): array
{
    return [
        'id' => 'cmp_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'encrypted_content' => 'encrypted_string_value',
        'type' => 'compaction',
        'created_by' => 'user_123',
    ];
}

/**
 * @return resource
 */
function responseCompletionStream()
{
    return fopen(__DIR__.'/Streams/ResponseCompletionCreate.txt', 'r');
}

/**
 * @return resource
 */
function responseImageGenerationStream()
{
    return fopen(__DIR__.'/Streams/ResponseImageGenerationCreate.txt', 'r');
}

/**
 * @return resource
 */
function responseCodeInterpreterStream()
{
    return fopen(__DIR__.'/Streams/ResponseCodeInterpreterCreate.txt', 'r');
}

/**
 * @return resource
 */
function responseCompletionSteamCreatedEvent()
{
    return fopen(__DIR__.'/Streams/ResponseCreatedResponse.txt', 'r');
}

function responseOutputTextDeltaLogprobsEvent()
{
    return fopen(__DIR__.'/Streams/ResponseOutputTextDeltaLogprobs.txt', 'r');
}

function responseOutputTextDoneLogprobsEvent()
{
    return fopen(__DIR__.'/Streams/ResponseOutputTextDoneLogprobs.txt', 'r');
}

function responseReasoningTextDeltaEvent()
{
    return fopen(__DIR__.'/Streams/ResponseReasoningTextDelta.txt', 'r');
}

function responseReasoningTextDoneEvent()
{
    return fopen(__DIR__.'/Streams/ResponseReasoningTextDone.txt', 'r');
}

function responseApplyPatchCallOperationDiffDeltaEvent()
{
    return fopen(__DIR__.'/Streams/ResponseApplyPatchCallOperationDiffDelta.txt', 'r');
}

function responseApplyPatchCallOperationDiffDoneEvent()
{
    return fopen(__DIR__.'/Streams/ResponseApplyPatchCallOperationDiffDone.txt', 'r');
}

function responseRateLimitsUpdatedEvent()
{
    return fopen(__DIR__.'/Streams/ResponseRateLimitsUpdated.txt', 'r');
}

function responseOutputItemCompactionDoneEvent()
{
    return fopen(__DIR__.'/Streams/ResponseOutputItemCompactionDone.txt', 'r');
}

function responseOutputItemToolSearchCallAddedEvent()
{
    return fopen(__DIR__.'/Streams/ResponseOutputItemToolSearchCallAdded.txt', 'r');
}

function responseOutputItemToolSearchOutputDoneEvent()
{
    return fopen(__DIR__.'/Streams/ResponseOutputItemToolSearchOutputDone.txt', 'r');
}

function responseOutputItemApplyPatchCallDoneEvent()
{
    return fopen(__DIR__.'/Streams/ResponseOutputItemApplyPatchCallDone.txt', 'r');
}

function responseShellEvents()
{
    return fopen(__DIR__.'/Streams/ResponseShell.txt', 'r');
}

function responseCustomToolCallEvents()
{
    return fopen(__DIR__.'/Streams/ResponseCustomToolCall.txt', 'r');
}

function responseCompactionCompactingEvents()
{
    return fopen(__DIR__.'/Streams/ResponseCompactionCompacting.txt', 'r');
}

function responseRefusalDeltaEvent()
{
    return fopen(__DIR__.'/Streams/ResponseRefusalDelta.txt', 'r');
}

function responseRefusalDoneEvent()
{
    return fopen(__DIR__.'/Streams/ResponseRefusalDone.txt', 'r');
}
