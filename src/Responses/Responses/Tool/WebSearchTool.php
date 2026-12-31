<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Tool;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type WebSearchFiltersType from WebSearchFilters
 * @phpstan-import-type WebSearchImageSettingsType from WebSearchImageSettings
 * @phpstan-import-type UserLocationType from WebSearchUserLocation
 *
 * @phpstan-type WebSearchToolType array{type: 'web_search'|'web_search_2025_08_26'|'web_search_preview'|'web_search_preview_2025_03_11', search_context_size?: 'low'|'medium'|'high'|null, user_location?: ?UserLocationType, search_content_types?: array<int, 'image'|'text'>, image_settings?: WebSearchImageSettingsType, filters?: ?WebSearchFiltersType, external_web_access?: ?bool, return_token_budget?: ?string}
 *
 * @implements ResponseContract<WebSearchToolType>
 */
final class WebSearchTool implements ResponseContract
{
    /**
     * @use ArrayAccessible<WebSearchToolType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'web_search'|'web_search_2025_08_26'|'web_search_preview'|'web_search_preview_2025_03_11'  $type
     * @param  'low'|'medium'|'high'|null  $searchContextSize
     * @param  ?array<int, 'image'|'text'>  $searchContentTypes
     */
    private function __construct(
        public readonly string $type,
        public readonly ?string $searchContextSize,
        public readonly ?WebSearchUserLocation $userLocation,
        public readonly ?array $searchContentTypes,
        public readonly ?WebSearchImageSettings $imageSettings,
        public readonly ?WebSearchFilters $filters,
        public readonly ?bool $externalWebAccess,
        public readonly ?string $returnTokenBudget,
    ) {}

    /**
     * @param  WebSearchToolType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            searchContextSize: $attributes['search_context_size'] ?? null,
            userLocation: isset($attributes['user_location'])
                ? WebSearchUserLocation::from($attributes['user_location'])
                : null,
            searchContentTypes: $attributes['search_content_types'] ?? null,
            imageSettings: isset($attributes['image_settings'])
                ? WebSearchImageSettings::from($attributes['image_settings'])
                : null,
            filters: isset($attributes['filters'])
                ? WebSearchFilters::from($attributes['filters'])
                : null,
            externalWebAccess: $attributes['external_web_access'] ?? null,
            returnTokenBudget: $attributes['return_token_budget'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'type' => $this->type,
            'search_context_size' => $this->searchContextSize,
            'user_location' => $this->userLocation?->toArray(),
        ];

        if ($this->searchContentTypes !== null) {
            $data['search_content_types'] = $this->searchContentTypes;
        }

        if ($this->imageSettings instanceof WebSearchImageSettings) {
            $data['image_settings'] = $this->imageSettings->toArray();
        }

        if ($this->filters instanceof WebSearchFilters) {
            $data['filters'] = $this->filters->toArray();
        }

        if ($this->externalWebAccess !== null) {
            $data['external_web_access'] = $this->externalWebAccess;
        }

        if ($this->returnTokenBudget !== null) {
            $data['return_token_budget'] = $this->returnTokenBudget;
        }

        return $data;
    }
}
