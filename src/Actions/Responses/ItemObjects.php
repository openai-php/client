<?php

declare(strict_types=1);

namespace OpenAI\Actions\Responses;

use OpenAI\Responses\Responses\Input\ApplyPatchToolCallOutput;
use OpenAI\Responses\Responses\Input\ComputerToolCallOutput;
use OpenAI\Responses\Responses\Input\CustomToolCallOutput;
use OpenAI\Responses\Responses\Input\FunctionToolCallOutput;
use OpenAI\Responses\Responses\Input\InputMessage;
use OpenAI\Responses\Responses\Input\LocalShellCallOutput;
use OpenAI\Responses\Responses\Input\McpApprovalResponse;
use OpenAI\Responses\Responses\Output\OutputAdditionalTools;
use OpenAI\Responses\Responses\Output\OutputApplyPatchToolCall;
use OpenAI\Responses\Responses\Output\OutputClockCall;
use OpenAI\Responses\Responses\Output\OutputClockCallOutput;
use OpenAI\Responses\Responses\Output\OutputCodeInterpreterToolCall;
use OpenAI\Responses\Responses\Output\OutputCompaction;
use OpenAI\Responses\Responses\Output\OutputComputerToolCall;
use OpenAI\Responses\Responses\Output\OutputConfigurationUpdate;
use OpenAI\Responses\Responses\Output\OutputCurrentTimeReminder;
use OpenAI\Responses\Responses\Output\OutputCustomToolCall;
use OpenAI\Responses\Responses\Output\OutputFileSearchToolCall;
use OpenAI\Responses\Responses\Output\OutputFunctionToolCall;
use OpenAI\Responses\Responses\Output\OutputImageGenerationToolCall;
use OpenAI\Responses\Responses\Output\OutputLocalShellCall;
use OpenAI\Responses\Responses\Output\OutputMcpApprovalRequest;
use OpenAI\Responses\Responses\Output\OutputMcpCall;
use OpenAI\Responses\Responses\Output\OutputMcpListTools;
use OpenAI\Responses\Responses\Output\OutputMessage;
use OpenAI\Responses\Responses\Output\OutputProgram;
use OpenAI\Responses\Responses\Output\OutputProgramOutput;
use OpenAI\Responses\Responses\Output\OutputReasoning;
use OpenAI\Responses\Responses\Output\OutputReasoningDeadline;
use OpenAI\Responses\Responses\Output\OutputShellCall;
use OpenAI\Responses\Responses\Output\OutputShellCallOutput;
use OpenAI\Responses\Responses\Output\OutputToolSearchCall;
use OpenAI\Responses\Responses\Output\OutputToolSearchOutput;
use OpenAI\Responses\Responses\Output\OutputVideoMetadataCall;
use OpenAI\Responses\Responses\Output\OutputVideoMetadataCallOutput;
use OpenAI\Responses\Responses\Output\OutputVideoReadCall;
use OpenAI\Responses\Responses\Output\OutputVideoReadCallOutput;
use OpenAI\Responses\Responses\Output\OutputWebSearchToolCall;

/**
 * @phpstan-import-type ApplyPatchToolCallOutputType from ApplyPatchToolCallOutput
 * @phpstan-import-type InputMessageType from InputMessage
 * @phpstan-import-type ComputerToolCallOutputType from ComputerToolCallOutput
 * @phpstan-import-type FunctionToolCallOutputType from FunctionToolCallOutput
 * @phpstan-import-type LocalShellCallOutputType from LocalShellCallOutput
 * @phpstan-import-type McpApprovalResponseType from McpApprovalResponse
 * @phpstan-import-type CustomToolCallOutputType from CustomToolCallOutput
 * @phpstan-import-type OutputComputerToolCallType from OutputComputerToolCall
 * @phpstan-import-type OutputApplyPatchToolCallType from OutputApplyPatchToolCall
 * @phpstan-import-type OutputShellCallType from OutputShellCall
 * @phpstan-import-type OutputShellCallOutputType from OutputShellCallOutput
 * @phpstan-import-type OutputFileSearchToolCallType from OutputFileSearchToolCall
 * @phpstan-import-type OutputFunctionToolCallType from OutputFunctionToolCall
 * @phpstan-import-type OutputMessageType from OutputMessage
 * @phpstan-import-type OutputReasoningType from OutputReasoning
 * @phpstan-import-type OutputWebSearchToolCallType from OutputWebSearchToolCall
 * @phpstan-import-type OutputMcpListToolsType from OutputMcpListTools
 * @phpstan-import-type OutputMcpApprovalRequestType from OutputMcpApprovalRequest
 * @phpstan-import-type OutputMcpCallType from OutputMcpCall
 * @phpstan-import-type OutputImageGenerationToolCallType from OutputImageGenerationToolCall
 * @phpstan-import-type OutputCodeInterpreterToolCallType from OutputCodeInterpreterToolCall
 * @phpstan-import-type OutputLocalShellCallType from OutputLocalShellCall
 * @phpstan-import-type OutputCustomToolCallType from OutputCustomToolCall
 * @phpstan-import-type OutputProgramType from OutputProgram
 * @phpstan-import-type OutputProgramOutputType from OutputProgramOutput
 * @phpstan-import-type OutputClockCallType from OutputClockCall
 * @phpstan-import-type OutputClockCallOutputType from OutputClockCallOutput
 * @phpstan-import-type OutputReasoningDeadlineType from OutputReasoningDeadline
 * @phpstan-import-type OutputAdditionalToolsType from OutputAdditionalTools
 * @phpstan-import-type OutputConfigurationUpdateType from OutputConfigurationUpdate
 * @phpstan-import-type OutputCurrentTimeReminderType from OutputCurrentTimeReminder
 * @phpstan-import-type OutputVideoMetadataCallType from OutputVideoMetadataCall
 * @phpstan-import-type OutputVideoMetadataCallOutputType from OutputVideoMetadataCallOutput
 * @phpstan-import-type OutputVideoReadCallType from OutputVideoReadCall
 * @phpstan-import-type OutputVideoReadCallOutputType from OutputVideoReadCallOutput
 * @phpstan-import-type OutputToolSearchCallType from OutputToolSearchCall
 * @phpstan-import-type OutputToolSearchOutputType from OutputToolSearchOutput
 * @phpstan-import-type OutputCompactionType from OutputCompaction
 *
 * @phpstan-type ResponseItemObjectTypes array<int, ApplyPatchToolCallOutputType|InputMessageType|ComputerToolCallOutputType|FunctionToolCallOutputType|LocalShellCallOutputType|McpApprovalResponseType|CustomToolCallOutputType|OutputApplyPatchToolCallType|OutputShellCallType|OutputShellCallOutputType|OutputComputerToolCallType|OutputFileSearchToolCallType|OutputFunctionToolCallType|OutputMessageType|OutputReasoningType|OutputWebSearchToolCallType|OutputMcpListToolsType|OutputMcpApprovalRequestType|OutputMcpCallType|OutputImageGenerationToolCallType|OutputCodeInterpreterToolCallType|OutputLocalShellCallType|OutputCustomToolCallType|OutputProgramType|OutputProgramOutputType|OutputClockCallType|OutputClockCallOutputType|OutputReasoningDeadlineType|OutputAdditionalToolsType|OutputConfigurationUpdateType|OutputCurrentTimeReminderType|OutputVideoMetadataCallType|OutputVideoMetadataCallOutputType|OutputVideoReadCallType|OutputVideoReadCallOutputType|OutputToolSearchCallType|OutputToolSearchOutputType|OutputCompactionType>
 * @phpstan-type ResponseItemObjectReturnType array<int, ApplyPatchToolCallOutput|InputMessage|ComputerToolCallOutput|FunctionToolCallOutput|LocalShellCallOutput|McpApprovalResponse|CustomToolCallOutput|OutputApplyPatchToolCall|OutputShellCall|OutputShellCallOutput|OutputMessage|OutputComputerToolCall|OutputFileSearchToolCall|OutputWebSearchToolCall|OutputFunctionToolCall|OutputReasoning|OutputMcpListTools|OutputMcpApprovalRequest|OutputMcpCall|OutputImageGenerationToolCall|OutputCodeInterpreterToolCall|OutputLocalShellCall|OutputCustomToolCall|OutputProgram|OutputProgramOutput|OutputClockCall|OutputClockCallOutput|OutputReasoningDeadline|OutputAdditionalTools|OutputConfigurationUpdate|OutputCurrentTimeReminder|OutputVideoMetadataCall|OutputVideoMetadataCallOutput|OutputVideoReadCall|OutputVideoReadCallOutput|OutputToolSearchCall|OutputToolSearchOutput|OutputCompaction>
 */
final class ItemObjects
{
    /**
     * @param  ResponseItemObjectTypes  $outputItems
     * @return ResponseItemObjectReturnType
     */
    public static function parse(array $outputItems): array
    {
        return array_map(
            fn (array $item): ApplyPatchToolCallOutput|InputMessage|ComputerToolCallOutput|FunctionToolCallOutput|LocalShellCallOutput|McpApprovalResponse|CustomToolCallOutput|OutputApplyPatchToolCall|OutputShellCall|OutputShellCallOutput|OutputMessage|OutputComputerToolCall|OutputFileSearchToolCall|OutputWebSearchToolCall|OutputFunctionToolCall|OutputReasoning|OutputMcpListTools|OutputMcpApprovalRequest|OutputMcpCall|OutputImageGenerationToolCall|OutputCodeInterpreterToolCall|OutputLocalShellCall|OutputCustomToolCall|OutputProgram|OutputProgramOutput|OutputClockCall|OutputClockCallOutput|OutputReasoningDeadline|OutputAdditionalTools|OutputConfigurationUpdate|OutputCurrentTimeReminder|OutputVideoMetadataCall|OutputVideoMetadataCallOutput|OutputVideoReadCall|OutputVideoReadCallOutput|OutputToolSearchCall|OutputToolSearchOutput|OutputCompaction => match ($item['type']) {
                'shell_call' => OutputShellCall::from($item),
                'shell_call_output' => OutputShellCallOutput::from($item),
                'message' => $item['role'] === 'assistant' ? OutputMessage::from($item) : InputMessage::from($item),
                'file_search_call' => OutputFileSearchToolCall::from($item),
                'function_call' => OutputFunctionToolCall::from($item),
                'function_call_output' => FunctionToolCallOutput::from($item),
                'web_search_call' => OutputWebSearchToolCall::from($item),
                'computer_call' => OutputComputerToolCall::from($item),
                'computer_call_output' => ComputerToolCallOutput::from($item),
                'reasoning' => OutputReasoning::from($item),
                'mcp_list_tools' => OutputMcpListTools::from($item),
                'mcp_approval_request' => OutputMcpApprovalRequest::from($item),
                'mcp_call' => OutputMcpCall::from($item),
                'image_generation_call' => OutputImageGenerationToolCall::from($item),
                'code_interpreter_call' => OutputCodeInterpreterToolCall::from($item),
                'local_shell_call' => OutputLocalShellCall::from($item),
                'custom_tool_call' => OutputCustomToolCall::from($item),
                'local_shell_call_output' => LocalShellCallOutput::from($item),
                'custom_tool_call_output' => CustomToolCallOutput::from($item),
                'mcp_approval_response' => McpApprovalResponse::from($item),
                'program' => OutputProgram::from($item),
                'program_output' => OutputProgramOutput::from($item),
                'clock_call' => OutputClockCall::from($item),
                'clock_call_output' => OutputClockCallOutput::from($item),
                'reasoning_deadline' => OutputReasoningDeadline::from($item),
                'additional_tools' => OutputAdditionalTools::from($item),
                'configuration_update' => OutputConfigurationUpdate::from($item),
                'current_time_reminder' => OutputCurrentTimeReminder::from($item),
                'video_metadata_call' => OutputVideoMetadataCall::from($item),
                'video_metadata_call_output' => OutputVideoMetadataCallOutput::from($item),
                'video_read_call' => OutputVideoReadCall::from($item),
                'video_read_call_output' => OutputVideoReadCallOutput::from($item),
                'apply_patch_call' => OutputApplyPatchToolCall::from($item),
                'apply_patch_call_output' => ApplyPatchToolCallOutput::from($item),
                'tool_search_call' => OutputToolSearchCall::from($item),
                'tool_search_output' => OutputToolSearchOutput::from($item),
                'compaction' => OutputCompaction::from($item), // @phpstan-ignore match.alwaysTrue
                default => throw new \UnexpectedValueException('Uh oh! We do not recognize this type. Please submit a bug to openai-php/client on GitHub!'),
            },
            $outputItems,
        );
    }
}
