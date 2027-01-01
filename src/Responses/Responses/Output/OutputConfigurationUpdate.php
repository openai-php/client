<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type OutputConfigurationUpdateReasoningType from OutputConfigurationUpdateReasoning
 * @phpstan-import-type OutputConfigurationUpdateTextType from OutputConfigurationUpdateText
 * @phpstan-import-type OutputConfigurationUpdateToolsType from OutputConfigurationUpdateTools
 *
 * @phpstan-type OutputConfigurationUpdateType array{id: string, type: 'configuration_update', reasoning?: OutputConfigurationUpdateReasoningType|null, text?: OutputConfigurationUpdateTextType|null, tools?: OutputConfigurationUpdateToolsType|null}
 *
 * @implements ResponseContract<OutputConfigurationUpdateType>
 */
final class OutputConfigurationUpdate implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutputConfigurationUpdateType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'configuration_update'  $type
     */
    private function __construct(
        public readonly string $id,
        public readonly string $type,
        public readonly ?OutputConfigurationUpdateReasoning $reasoning,
        public readonly ?OutputConfigurationUpdateText $text,
        public readonly ?OutputConfigurationUpdateTools $tools,
    ) {}

    /**
     * @param  OutputConfigurationUpdateType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: $attributes['id'],
            type: $attributes['type'],
            reasoning: isset($attributes['reasoning']) ? OutputConfigurationUpdateReasoning::from($attributes['reasoning']) : null,
            text: isset($attributes['text']) ? OutputConfigurationUpdateText::from($attributes['text']) : null,
            tools: isset($attributes['tools']) ? OutputConfigurationUpdateTools::from($attributes['tools']) : null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'type' => $this->type,
        ];

        if ($this->reasoning !== null) {
            $data['reasoning'] = $this->reasoning->toArray();
        }

        if ($this->text !== null) {
            $data['text'] = $this->text->toArray();
        }

        if ($this->tools !== null) {
            $data['tools'] = $this->tools->toArray();
        }

        return $data;
    }
}
