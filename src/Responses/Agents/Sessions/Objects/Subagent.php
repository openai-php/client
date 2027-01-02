<?php

declare(strict_types=1);

namespace OpenAI\Responses\Agents\Sessions\Objects;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Responses\CreateResponseUsage;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type UsageType from CreateResponseUsage
 *
 * @phpstan-type SubagentType array{id: string, object: 'agent.session.subagent', session_id: string, parent_agent_id: string, name: string|null, status: string, instructions: array<int, array<string, mixed>>|null, opened_at: int, closed_at: int|null, usage?: UsageType|null}
 *
 * @implements ResponseContract<SubagentType>
 */
final readonly class Subagent implements ResponseContract
{
    /**
     * @use ArrayAccessible<SubagentType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'agent.session.subagent'  $object
     * @param  array<int, array<string, mixed>>|null  $instructions
     */
    private function __construct(
        public string $id,
        public string $object,
        public string $sessionId,
        public string $parentAgentId,
        public ?string $name,
        public string $status,
        public ?array $instructions,
        public int $openedAt,
        public ?int $closedAt,
        public ?CreateResponseUsage $usage,
        private bool $hasUsage,
    ) {}

    /**
     * @param  SubagentType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: $attributes['id'],
            object: $attributes['object'],
            sessionId: $attributes['session_id'],
            parentAgentId: $attributes['parent_agent_id'],
            name: $attributes['name'],
            status: $attributes['status'],
            instructions: $attributes['instructions'],
            openedAt: $attributes['opened_at'],
            closedAt: $attributes['closed_at'],
            usage: isset($attributes['usage']) ? CreateResponseUsage::from($attributes['usage']) : null,
            hasUsage: array_key_exists('usage', $attributes),
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $attributes = [
            'id' => $this->id,
            'object' => $this->object,
            'session_id' => $this->sessionId,
            'parent_agent_id' => $this->parentAgentId,
            'name' => $this->name,
            'status' => $this->status,
            'instructions' => $this->instructions,
            'opened_at' => $this->openedAt,
            'closed_at' => $this->closedAt,
        ];

        if ($this->hasUsage) {
            $attributes['usage'] = $this->usage?->toArray();
        }

        return $attributes;
    }
}
