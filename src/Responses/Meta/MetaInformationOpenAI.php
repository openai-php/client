<?php

namespace OpenAI\Responses\Meta;

final readonly class MetaInformationOpenAI
{
    private function __construct(
        public ?string $model,
        public ?string $organization,
        public ?string $project,
        public ?string $version,
        public ?int $processingMs,
    ) {}

    /**
     * @param  array{model: ?string, organization: ?string, project: ?string, version: ?string, processingMs: ?int}  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            $attributes['model'],
            $attributes['organization'],
            $attributes['project'],
            $attributes['version'],
            $attributes['processingMs'],
        );
    }
}
