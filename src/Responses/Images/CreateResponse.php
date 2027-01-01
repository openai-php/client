<?php

declare(strict_types=1);

namespace OpenAI\Responses\Images;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Concerns\HasMetaInformation;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type ImageResponseSvgUsageType from ImageResponseSvgUsage
 *
 * @implements ResponseContract<array{created: int, data: array<int, array{url?: string, b64_json?: string, revised_prompt?: string, encrypted_edit_state?: string, generation_id?: string}>, usage?: array{total_tokens: int, input_tokens: int|null, output_tokens: int|null, input_tokens_details: array{text_tokens: int, image_tokens: int}|null, output_tokens_details?: array{text_tokens: int, image_tokens: int}}, background?: string, output_format?: string, quality?: string, size?: string, model?: string, safety_identifier?: string, svg_usage?: ImageResponseSvgUsageType}>
 */
final class CreateResponse implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<array{created: int, data: array<int, array{url?: string, b64_json?: string, revised_prompt?: string, encrypted_edit_state?: string, generation_id?: string}>, usage?: array{total_tokens: int, input_tokens: int|null, output_tokens: int|null, input_tokens_details: array{text_tokens: int, image_tokens: int}|null, output_tokens_details?: array{text_tokens: int, image_tokens: int}}, background?: string, output_format?: string, quality?: string, size?: string, model?: string, safety_identifier?: string, svg_usage?: ImageResponseSvgUsageType}>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    /**
     * @param  array<int, CreateResponseData>  $data
     */
    private function __construct(
        public readonly int $created,
        public readonly array $data,
        private readonly MetaInformation $meta,
        public readonly ?ImageResponseUsage $usage = null,
        public readonly ?string $background = null,
        public readonly ?string $outputFormat = null,
        public readonly ?string $quality = null,
        public readonly ?string $size = null,
        public readonly ?string $model = null,
        public readonly ?string $safetyIdentifier = null,
        public readonly ?ImageResponseSvgUsage $svgUsage = null,
    ) {}

    /**
     * Acts as static factory, and returns a new Response instance.
     *
     * @param  array{created: int, data: array<int, array{url?: string, b64_json?: string, revised_prompt?: string, encrypted_edit_state?: string, generation_id?: string}>, usage?: array{total_tokens: int, input_tokens?: int, output_tokens?: int, input_tokens_details?: array{text_tokens: int, image_tokens: int}, output_tokens_details?: array{text_tokens: int, image_tokens: int}}, background?: string|null, output_format?: string|null, quality?: string|null, size?: string|null, model?: string|null, safety_identifier?: string|null, svg_usage?: ImageResponseSvgUsageType|null}  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        $results = array_map(CreateResponseData::from(...), $attributes['data']);

        return new self(
            $attributes['created'],
            $results,
            $meta,
            isset($attributes['usage']) ? ImageResponseUsage::from($attributes['usage']) : null,
            $attributes['background'] ?? null,
            $attributes['output_format'] ?? null,
            $attributes['quality'] ?? null,
            $attributes['size'] ?? null,
            $attributes['model'] ?? null,
            $attributes['safety_identifier'] ?? null,
            isset($attributes['svg_usage']) ? ImageResponseSvgUsage::from($attributes['svg_usage']) : null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $result = [
            'created' => $this->created,
            'data' => array_map(
                static fn (CreateResponseData $result): array => $result->toArray(),
                $this->data,
            ),
        ];

        if ($this->usage instanceof ImageResponseUsage) {
            $result['usage'] = $this->usage->toArray();
        }

        if ($this->background !== null) {
            $result['background'] = $this->background;
        }

        if ($this->outputFormat !== null) {
            $result['output_format'] = $this->outputFormat;
        }

        if ($this->quality !== null) {
            $result['quality'] = $this->quality;
        }

        if ($this->size !== null) {
            $result['size'] = $this->size;
        }

        if ($this->model !== null) {
            $result['model'] = $this->model;
        }

        if ($this->safetyIdentifier !== null) {
            $result['safety_identifier'] = $this->safetyIdentifier;
        }

        if ($this->svgUsage instanceof ImageResponseSvgUsage) {
            $result['svg_usage'] = $this->svgUsage->toArray();
        }

        return $result;
    }
}
