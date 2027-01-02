<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output\WebSearch;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type WebSearchActionSourcesType array{type: 'url'|'api', url: string|null, name?: string}
 *
 * @implements ResponseContract<WebSearchActionSourcesType>
 */
final class OutputWebSearchActionSources implements ResponseContract
{
    /**
     * @use ArrayAccessible<WebSearchActionSourcesType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'url'|'api'  $type
     */
    private function __construct(
        public readonly string $type,
        public readonly ?string $url,
        public readonly ?string $name = null,
    ) {}

    /**
     * @param  WebSearchActionSourcesType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            url: $attributes['url'] ?? null,
            name: $attributes['name'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'type' => $this->type,
            'url' => $this->url,
        ];

        if ($this->name !== null) {
            $data['name'] = $this->name;
        }

        return $data;
    }
}
