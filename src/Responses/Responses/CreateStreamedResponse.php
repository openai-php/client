<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Exceptions\UnknownEventException;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\Responses\Streaming\ApplyPatchCallOperationDiffDelta;
use OpenAI\Responses\Responses\Streaming\ApplyPatchCallOperationDiffDone;
use OpenAI\Responses\Responses\Streaming\CodeInterpreterCall;
use OpenAI\Responses\Responses\Streaming\CodeInterpreterCodeDelta;
use OpenAI\Responses\Responses\Streaming\CodeInterpreterCodeDone;
use OpenAI\Responses\Responses\Streaming\CompactionCompacting;
use OpenAI\Responses\Responses\Streaming\ContentPart;
use OpenAI\Responses\Responses\Streaming\CustomToolCallInputDelta;
use OpenAI\Responses\Responses\Streaming\CustomToolCallInputDone;
use OpenAI\Responses\Responses\Streaming\Error;
use OpenAI\Responses\Responses\Streaming\FileSearchCall;
use OpenAI\Responses\Responses\Streaming\FunctionCallArgumentsDelta;
use OpenAI\Responses\Responses\Streaming\FunctionCallArgumentsDone;
use OpenAI\Responses\Responses\Streaming\ImageGenerationPart;
use OpenAI\Responses\Responses\Streaming\ImageGenerationPartialImage;
use OpenAI\Responses\Responses\Streaming\McpCall;
use OpenAI\Responses\Responses\Streaming\McpCallArgumentsDelta;
use OpenAI\Responses\Responses\Streaming\McpCallArgumentsDone;
use OpenAI\Responses\Responses\Streaming\McpListTools;
use OpenAI\Responses\Responses\Streaming\McpListToolsInProgress;
use OpenAI\Responses\Responses\Streaming\OutputItem;
use OpenAI\Responses\Responses\Streaming\OutputTextAnnotationAdded;
use OpenAI\Responses\Responses\Streaming\OutputTextDelta;
use OpenAI\Responses\Responses\Streaming\OutputTextDone;
use OpenAI\Responses\Responses\Streaming\RateLimits;
use OpenAI\Responses\Responses\Streaming\ReasoningSummaryPart;
use OpenAI\Responses\Responses\Streaming\ReasoningSummaryTextDelta;
use OpenAI\Responses\Responses\Streaming\ReasoningSummaryTextDone;
use OpenAI\Responses\Responses\Streaming\ReasoningTextDelta;
use OpenAI\Responses\Responses\Streaming\ReasoningTextDone;
use OpenAI\Responses\Responses\Streaming\RefusalDelta;
use OpenAI\Responses\Responses\Streaming\RefusalDone;
use OpenAI\Responses\Responses\Streaming\Response;
use OpenAI\Responses\Responses\Streaming\ShellCallCommand;
use OpenAI\Responses\Responses\Streaming\ShellCallCommandDelta;
use OpenAI\Responses\Responses\Streaming\ShellCallOutputContentDelta;
use OpenAI\Responses\Responses\Streaming\ShellCallOutputContentDone;
use OpenAI\Responses\Responses\Streaming\WebSearchCall;
use OpenAI\Testing\Responses\Concerns\FakeableForStreamedResponse;

/**
 * @phpstan-type CreateStreamedResponseType array{event: string, data: array<string, mixed>}
 *
 * @implements ResponseContract<CreateStreamedResponseType>
 */
final class CreateStreamedResponse implements ResponseContract
{
    /**
     * @use ArrayAccessible<CreateStreamedResponseType>
     */
    use ArrayAccessible;

    use FakeableForStreamedResponse;

    private function __construct(
        public readonly string $event,
        public readonly Response|OutputItem|ContentPart|OutputTextDelta|OutputTextAnnotationAdded|OutputTextDone|RefusalDelta|RefusalDone|FunctionCallArgumentsDelta|FunctionCallArgumentsDone|CustomToolCallInputDelta|CustomToolCallInputDone|ApplyPatchCallOperationDiffDelta|ApplyPatchCallOperationDiffDone|ShellCallCommand|ShellCallCommandDelta|ShellCallOutputContentDelta|ShellCallOutputContentDone|FileSearchCall|WebSearchCall|CodeInterpreterCall|CodeInterpreterCodeDelta|CodeInterpreterCodeDone|ReasoningSummaryPart|ReasoningSummaryTextDelta|ReasoningSummaryTextDone|ReasoningTextDelta|ReasoningTextDone|McpListTools|McpListToolsInProgress|McpCall|McpCallArgumentsDelta|McpCallArgumentsDone|ImageGenerationPart|ImageGenerationPartialImage|RateLimits|CompactionCompacting|Error $response,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function from(array $attributes): self
    {
        $event = $attributes['type'] ?? throw new UnknownEventException('Missing event type in streamed response');

        if (! is_string($event)) {
            throw new UnknownEventException('Invalid event type in streamed response');
        }

        /** @var MetaInformation $meta */
        $meta = $attributes['__meta'];
        unset($attributes['__meta']);

        $response = match ($event) {
            'response.created',
            'response.queued',
            'response.in_progress',
            'response.completed',
            'response.failed',
            'response.incomplete' => Response::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.output_item.added',
            'response.output_item.done' => OutputItem::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.content_part.added',
            'response.content_part.done' => ContentPart::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.output_text.delta' => OutputTextDelta::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.output_text.done' => OutputTextDone::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.output_text.annotation.added' => OutputTextAnnotationAdded::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.refusal.delta' => RefusalDelta::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.refusal.done' => RefusalDone::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.function_call_arguments.delta' => FunctionCallArgumentsDelta::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.function_call_arguments.done' => FunctionCallArgumentsDone::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.custom_tool_call_input.delta' => CustomToolCallInputDelta::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.custom_tool_call_input.done' => CustomToolCallInputDone::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.shell_call_command.added',
            'response.shell_call_command.done' => ShellCallCommand::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.shell_call_command.delta' => ShellCallCommandDelta::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.shell_call_output_content.delta' => ShellCallOutputContentDelta::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.shell_call_output_content.done' => ShellCallOutputContentDone::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.apply_patch_call_operation_diff.delta' => ApplyPatchCallOperationDiffDelta::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.apply_patch_call_operation_diff.done' => ApplyPatchCallOperationDiffDone::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.file_search_call.in_progress',
            'response.file_search_call.searching',
            'response.file_search_call.completed' => FileSearchCall::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.web_search_call.in_progress',
            'response.web_search_call.searching',
            'response.web_search_call.completed' => WebSearchCall::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.code_interpreter_call.in_progress',
            'response.code_interpreter_call.running',
            'response.code_interpreter_call.interpreting',
            'response.code_interpreter_call.completed' => CodeInterpreterCall::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.code_interpreter_call_code.delta' => CodeInterpreterCodeDelta::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.code_interpreter_call_code.done' => CodeInterpreterCodeDone::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.reasoning_summary_part.added',
            'response.reasoning_summary_part.done' => ReasoningSummaryPart::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.reasoning_summary_text.delta' => ReasoningSummaryTextDelta::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.reasoning_summary_text.done' => ReasoningSummaryTextDone::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.reasoning_text.delta' => ReasoningTextDelta::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.reasoning_text.done' => ReasoningTextDone::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.mcp_list_tools.in_progress' => McpListToolsInProgress::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.mcp_list_tools.failed',
            'response.mcp_list_tools.completed' => McpListTools::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.mcp_call.in_progress',
            'response.mcp_call.failed',
            'response.mcp_call.completed' => McpCall::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.mcp_call.arguments.delta',
            'response.mcp_call_arguments.delta' => McpCallArgumentsDelta::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.mcp_call.arguments.done',
            'response.mcp_call_arguments.done' => McpCallArgumentsDone::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.image_generation_call.completed',
            'response.image_generation_call.generating',
            'response.image_generation_call.in_progress' => ImageGenerationPart::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.image_generation_call.partial_image' => ImageGenerationPartialImage::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.rate_limits.updated' => RateLimits::from($attributes, $meta), // @phpstan-ignore argument.type
            'response.compaction.compacting' => CompactionCompacting::from($attributes, $meta), // @phpstan-ignore argument.type
            'error' => Error::from($attributes, $meta), // @phpstan-ignore argument.type
            default => throw new UnknownEventException('Unknown Responses streaming event: '.$event),
        };

        return new self(
            event: $event,
            response: $response,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'event' => $this->event,
            'data' => $this->response->toArray(),
        ];
    }
}
