<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Tool;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-import-type InputImageMaskType from ImageGenerationInputImageMask
 *
 * @phpstan-type SvgSettingsType array{model?: string|null, reasoning?: array{effort?: string|null}|null}
 * @phpstan-type ImageGenerationToolType array{type: 'image_generation', background: 'transparent'|'opaque'|'auto', input_image_mask: InputImageMaskType|null, model?: ?string, moderation: string, output_compression: int, output_format: 'png'|'webp'|'jpeg'|'gif'|'svg', partial_images: ?int, quality: 'low'|'medium'|'high'|'xhigh'|'max'|'auto', size: string, n?: int|null, action?: 'generate'|'edit'|'auto'|null, input_fidelity?: 'high'|'low'|null, complexity?: 'low'|'medium'|'high'|null, frame_count?: int|null, frame_duration_ms?: int|null, svg?: SvgSettingsType|null}
 *
 * @implements ResponseContract<ImageGenerationToolType>
 */
final readonly class ImageGenerationTool implements ResponseContract
{
    /**
     * @use ArrayAccessible<ImageGenerationToolType>
     */
    use ArrayAccessible;

    use Fakeable;

    /**
     * @param  'image_generation'  $type
     * @param  'transparent'|'opaque'|'auto'  $background
     * @param  'png'|'webp'|'jpeg'|'gif'|'svg'  $outputFormat
     * @param  'low'|'medium'|'high'|'xhigh'|'max'|'auto'  $quality
     * @param  'generate'|'edit'|'auto'|null  $action
     * @param  'high'|'low'|null  $inputFidelity
     * @param  'low'|'medium'|'high'|null  $complexity
     * @param  SvgSettingsType|null  $svg
     */
    private function __construct(
        public string $type,
        public string $background,
        public ?ImageGenerationInputImageMask $inputImageMask,
        public ?string $model,
        public string $moderation,
        public int $outputCompression,
        public string $outputFormat,
        public int $partialImages,
        public string $quality,
        public string $size,
        public ?int $n,
        public ?string $action,
        public ?string $inputFidelity,
        public ?string $complexity,
        public ?int $frameCount,
        public ?int $frameDurationMs,
        public ?array $svg,
    ) {}

    /**
     * @param  ImageGenerationToolType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            background: $attributes['background'],
            inputImageMask: isset($attributes['input_image_mask'])
                ? ImageGenerationInputImageMask::from($attributes['input_image_mask'])
                : null,
            model: $attributes['model'] ?? null,
            moderation: $attributes['moderation'],
            outputCompression: $attributes['output_compression'],
            outputFormat: $attributes['output_format'],
            partialImages: $attributes['partial_images'] ?? 0,
            quality: $attributes['quality'],
            size: $attributes['size'],
            n: $attributes['n'] ?? null,
            action: $attributes['action'] ?? null,
            inputFidelity: $attributes['input_fidelity'] ?? null,
            complexity: $attributes['complexity'] ?? null,
            frameCount: $attributes['frame_count'] ?? null,
            frameDurationMs: $attributes['frame_duration_ms'] ?? null,
            svg: $attributes['svg'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'type' => $this->type,
            'background' => $this->background,
            'input_image_mask' => $this->inputImageMask?->toArray(),
            'model' => $this->model,
            'moderation' => $this->moderation,
            'output_compression' => $this->outputCompression,
            'output_format' => $this->outputFormat,
            'partial_images' => $this->partialImages,
            'quality' => $this->quality,
            'size' => $this->size,
        ];

        if ($this->n !== null) {
            $data['n'] = $this->n;
        }

        if ($this->action !== null) {
            $data['action'] = $this->action;
        }

        if ($this->inputFidelity !== null) {
            $data['input_fidelity'] = $this->inputFidelity;
        }

        if ($this->complexity !== null) {
            $data['complexity'] = $this->complexity;
        }

        if ($this->frameCount !== null) {
            $data['frame_count'] = $this->frameCount;
        }

        if ($this->frameDurationMs !== null) {
            $data['frame_duration_ms'] = $this->frameDurationMs;
        }

        if ($this->svg !== null) {
            $data['svg'] = $this->svg;
        }

        return $data;
    }
}
