<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output\WebSearch;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type WebSearchActionSourcesType from OutputWebSearchActionSources
 *
 * @phpstan-type WebSearchActionType array{type: 'search'|'open_page'|'find_in_page', query?: string, sources?: array<int, WebSearchActionSourcesType>, queries?: array<int, string>, url?: string|null, pattern?: string}
 *
 * @implements ResponseContract<WebSearchActionType>
 */
final class OutputWebSearchAction implements ResponseContract
{
    /**
     * @use ArrayAccessible<WebSearchActionType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'search'|'open_page'|'find_in_page'  $type
     * @param  array<int, OutputWebSearchActionSources>  $sources
     * @param  array<int, string>|null  $queries
     */
    private function __construct(
        public readonly string $type,
        public readonly ?string $query,
        public readonly ?array $sources,
        public readonly ?array $queries = null,
        public readonly ?string $url = null,
        public readonly ?string $pattern = null,
    ) {}

    /**
     * @param  WebSearchActionType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            query: $attributes['query'] ?? null,
            sources: isset($attributes['sources'])
                ? array_map(
                    static fn (array $source): OutputWebSearchActionSources => OutputWebSearchActionSources::from($source),
                    $attributes['sources'],
                )
                : null,
            queries: $attributes['queries'] ?? null,
            url: $attributes['url'] ?? null,
            pattern: $attributes['pattern'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'type' => $this->type,
        ];

        if ($this->sources !== null) {
            $data['sources'] = array_map(
                static fn (OutputWebSearchActionSources $source): array => $source->toArray(),
                $this->sources,
            );
        }

        if ($this->query !== null) {
            $data['query'] = $this->query;
        }

        if ($this->queries !== null) {
            $data['queries'] = $this->queries;
        }

        if ($this->url !== null) {
            $data['url'] = $this->url;
        }

        if ($this->pattern !== null) {
            $data['pattern'] = $this->pattern;
        }

        return $data;
    }
}
