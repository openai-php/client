<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use LogicException;
use OpenAI\Actions\Responses\ToolObjects;
use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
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
 * @phpstan-import-type ResponseToolObjectTypes from ToolObjects
 * @phpstan-import-type OutputConfigurationUpdateToolReferenceType from OutputConfigurationUpdateToolReference
 *
 * @phpstan-type OutputConfigurationUpdateToolEntryType array{definition: ResponseToolObjectTypes[int]}|array{reference: OutputConfigurationUpdateToolReferenceType}
 *
 * @implements ResponseContract<OutputConfigurationUpdateToolEntryType>
 */
final class OutputConfigurationUpdateToolEntry implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutputConfigurationUpdateToolEntryType>
     */
    use ArrayAccessible;

    private function __construct(
        public readonly ApplyPatchTool|ShellTool|CodeInterpreterTool|ComputerTool|ComputerUseTool|CustomTool|FileSearchTool|FunctionTool|ImageGenerationTool|LocalShellTool|ClockTool|VideoReadTool|NamespaceTool|ProgrammaticToolCallingTool|RemoteMcpTool|ToolSearchTool|WebSearchTool|null $definition,
        public readonly ?OutputConfigurationUpdateToolReference $reference,
    ) {}

    /**
     * @param  OutputConfigurationUpdateToolEntryType  $attributes
     */
    public static function from(array $attributes): self
    {
        if (isset($attributes['definition'])) {
            return new self(ToolObjects::parse([$attributes['definition']])[0], null);
        }

        return new self(null, OutputConfigurationUpdateToolReference::from($attributes['reference']));
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        if ($this->reference !== null) {
            return ['reference' => $this->reference->toArray()];
        }

        if ($this->definition !== null) {
            return ['definition' => $this->definition->toArray()];
        }

        throw new LogicException('A tool update entry must have a definition or a reference.');
    }
}
