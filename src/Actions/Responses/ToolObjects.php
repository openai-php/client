<?php

declare(strict_types=1);

namespace OpenAI\Actions\Responses;

use OpenAI\Responses\Responses\Tool\ApplyPatchTool;
use OpenAI\Responses\Responses\Tool\ClockTool;
use OpenAI\Responses\Responses\Tool\CodeInterpreterTool;
use OpenAI\Responses\Responses\Tool\ComputerTool;
use OpenAI\Responses\Responses\Tool\ComputerUseTool;
use OpenAI\Responses\Responses\Tool\CustomTool;
use OpenAI\Responses\Responses\Tool\FileSearchTool;
use OpenAI\Responses\Responses\Tool\FunctionTool;
use OpenAI\Responses\Responses\Tool\ImageGenerationTool;
use OpenAI\Responses\Responses\Tool\LocalShellTool;
use OpenAI\Responses\Responses\Tool\NamespaceTool;
use OpenAI\Responses\Responses\Tool\ProgrammaticToolCallingTool;
use OpenAI\Responses\Responses\Tool\RemoteMcpTool;
use OpenAI\Responses\Responses\Tool\ShellTool;
use OpenAI\Responses\Responses\Tool\ToolSearchTool;
use OpenAI\Responses\Responses\Tool\VideoReadTool;
use OpenAI\Responses\Responses\Tool\WebSearchTool;

/**
 * @phpstan-import-type ApplyPatchToolType from ApplyPatchTool
 * @phpstan-import-type ShellToolType from ShellTool
 * @phpstan-import-type ClockToolType from ClockTool
 * @phpstan-import-type CodeInterpreterToolType from CodeInterpreterTool
 * @phpstan-import-type ComputerToolType from ComputerTool
 * @phpstan-import-type ComputerUseToolType from ComputerUseTool
 * @phpstan-import-type CustomToolType from CustomTool
 * @phpstan-import-type FileSearchToolType from FileSearchTool
 * @phpstan-import-type FunctionToolType from FunctionTool
 * @phpstan-import-type ImageGenerationToolType from ImageGenerationTool
 * @phpstan-import-type LocalShellToolType from LocalShellTool
 * @phpstan-import-type NamespaceToolType from NamespaceTool
 * @phpstan-import-type ProgrammaticToolCallingToolType from ProgrammaticToolCallingTool
 * @phpstan-import-type RemoteMcpToolType from RemoteMcpTool
 * @phpstan-import-type ToolSearchToolType from ToolSearchTool
 * @phpstan-import-type VideoReadToolType from VideoReadTool
 * @phpstan-import-type WebSearchToolType from WebSearchTool
 *
 * @phpstan-type ResponseToolObjectTypes array<int, ApplyPatchToolType|ShellToolType|CodeInterpreterToolType|ComputerToolType|ComputerUseToolType|CustomToolType|FileSearchToolType|FunctionToolType|ImageGenerationToolType|LocalShellToolType|ClockToolType|VideoReadToolType|NamespaceToolType|ProgrammaticToolCallingToolType|RemoteMcpToolType|ToolSearchToolType|WebSearchToolType>
 * @phpstan-type ResponseToolObjectReturnType array<int, ApplyPatchTool|ShellTool|CodeInterpreterTool|ComputerTool|ComputerUseTool|CustomTool|FileSearchTool|FunctionTool|ImageGenerationTool|LocalShellTool|ClockTool|VideoReadTool|NamespaceTool|ProgrammaticToolCallingTool|RemoteMcpTool|ToolSearchTool|WebSearchTool>
 */
final class ToolObjects
{
    /**
     * @param  ResponseToolObjectTypes  $toolItems
     * @return ResponseToolObjectReturnType
     */
    public static function parse(array $toolItems): array
    {
        return array_map(
            fn (array $tool): ApplyPatchTool|ShellTool|CodeInterpreterTool|ComputerTool|ComputerUseTool|CustomTool|FileSearchTool|FunctionTool|ImageGenerationTool|LocalShellTool|ClockTool|VideoReadTool|NamespaceTool|ProgrammaticToolCallingTool|RemoteMcpTool|ToolSearchTool|WebSearchTool => match ($tool['type']) {
                'file_search' => FileSearchTool::from($tool),
                'web_search', 'web_search_2025_08_26', 'web_search_preview', 'web_search_preview_2025_03_11' => WebSearchTool::from($tool),
                'function' => FunctionTool::from($tool),
                'computer' => ComputerTool::from($tool),
                'computer_use_preview' => ComputerUseTool::from($tool),
                'image_generation' => ImageGenerationTool::from($tool),
                'mcp' => RemoteMcpTool::from($tool),
                'code_interpreter' => CodeInterpreterTool::from($tool),
                'tool_search' => ToolSearchTool::from($tool),
                'namespace' => NamespaceTool::from($tool),
                'custom' => CustomTool::from($tool),
                'programmatic_tool_calling' => ProgrammaticToolCallingTool::from($tool),
                'shell' => ShellTool::from($tool),
                'apply_patch' => ApplyPatchTool::from($tool),
                'local_shell' => LocalShellTool::from($tool),
                'clock' => ClockTool::from($tool),
                'video_read' => VideoReadTool::from($tool),
            },
            $toolItems,
        );
    }
}
