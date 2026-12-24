<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Tool;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type McpToolNamesFilterType from McpToolNamesFilter
 *
 * @phpstan-type RemoteMcpToolType array{type: 'mcp', server_label: string, authorization: string|null, connector_id?: string|null, server_url: string|null, require_approval: 'never'|'always'|array<'never'|'always', McpToolNamesFilterType>|null, allowed_tools: array<int, string>|McpToolNamesFilterType|null, headers: array<string, string>|null, server_description?: string|null, allowed_callers?: array<int, 'direct'|'programmatic'>|null, defer_loading?: bool}
 *
 * @implements ResponseContract<RemoteMcpToolType>
 */
final class RemoteMcpTool implements ResponseContract
{
    /**
     * @use ArrayAccessible<RemoteMcpToolType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'mcp'  $type
     * @param  'never'|'always'|array<'never'|'always', McpToolNamesFilter>|null  $requireApproval
     * @param  array<int, string>|McpToolNamesFilter|null  $allowedTools
     * @param  array<string, string>|null  $headers
     * @param  array<int, 'direct'|'programmatic'>|null  $allowedCallers
     */
    private function __construct(
        public readonly string $type,
        public readonly string $serverLabel,
        public readonly ?string $serverUrl = null,
        public readonly string|array|null $requireApproval = null,
        public readonly array|McpToolNamesFilter|null $allowedTools = null,
        public readonly ?array $headers = null,
        public readonly ?string $connectorId = null,
        public readonly ?string $authorization = null,
        public readonly ?string $serverDescription = null,
        public readonly ?array $allowedCallers = null,
        public readonly ?bool $deferLoading = null,
    ) {}

    /**
     * @param  RemoteMcpToolType  $attributes
     */
    public static function from(array $attributes): self
    {
        $requireApproval = $attributes['require_approval'] ?? null;
        if (is_array($requireApproval)) {
            $requireApproval = array_map(
                function (array $approvalAttributes): McpToolNamesFilter {
                    return McpToolNamesFilter::from($approvalAttributes);
                },
                array_filter($requireApproval, fn (?array $item): bool => $item !== null)
            );
        }

        $allowedTools = $attributes['allowed_tools'] ?? null;
        if (isset($allowedTools['tool_names']) || isset($allowedTools['read_only'])) {
            $allowedTools = McpToolNamesFilter::from($allowedTools); // @phpstan-ignore argument.type
        }

        return new self(
            type: $attributes['type'],
            serverLabel: $attributes['server_label'],
            serverUrl: $attributes['server_url'] ?? null,
            requireApproval: $requireApproval,
            allowedTools: $allowedTools, // @phpstan-ignore argument.type
            headers: $attributes['headers'] ?? null,
            connectorId: $attributes['connector_id'] ?? null,
            authorization: $attributes['authorization'] ?? null,
            serverDescription: $attributes['server_description'] ?? null,
            allowedCallers: $attributes['allowed_callers'] ?? null,
            deferLoading: $attributes['defer_loading'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $requireApproval = $this->requireApproval;
        if (is_array($requireApproval)) {
            $requireApproval = array_map(function (McpToolNamesFilter $approvalFilter): array {
                return $approvalFilter->toArray();
            }, $requireApproval);
        }

        $allowedTools = $this->allowedTools;
        if ($allowedTools instanceof McpToolNamesFilter) {
            $allowedTools = $allowedTools->toArray();
        }

        $result = [
            'type' => $this->type,
            'server_label' => $this->serverLabel,
            'server_url' => $this->serverUrl,
            'require_approval' => $requireApproval,
            'allowed_tools' => $allowedTools,
            'headers' => $this->headers,
            'connector_id' => $this->connectorId,
            'authorization' => $this->authorization,
            'server_description' => $this->serverDescription,
        ];

        if ($this->allowedCallers !== null) {
            $result['allowed_callers'] = $this->allowedCallers;
        }

        if ($this->deferLoading !== null) {
            $result['defer_loading'] = $this->deferLoading;
        }

        return $result;
    }
}
