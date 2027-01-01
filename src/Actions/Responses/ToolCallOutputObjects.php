<?php

declare(strict_types=1);

namespace OpenAI\Actions\Responses;

use OpenAI\Responses\Responses\Input\FunctionToolCallOutputFile;
use OpenAI\Responses\Responses\Input\FunctionToolCallOutputImage;
use OpenAI\Responses\Responses\Input\FunctionToolCallOutputText;
use OpenAI\Responses\Responses\Input\InputMessageContentInputAudio;

/**
 * @phpstan-import-type FunctionToolCallOutputTextType from FunctionToolCallOutputText
 * @phpstan-import-type FunctionToolCallOutputImageType from FunctionToolCallOutputImage
 * @phpstan-import-type FunctionToolCallOutputFileType from FunctionToolCallOutputFile
 * @phpstan-import-type ContentInputAudioType from InputMessageContentInputAudio
 *
 * @phpstan-type ResponseToolCallOutputTypes string|array<int, FunctionToolCallOutputTextType|FunctionToolCallOutputImageType|FunctionToolCallOutputFileType|ContentInputAudioType>
 * @phpstan-type ResponseToolCallOutputReturnType string|array<int, FunctionToolCallOutputText|FunctionToolCallOutputImage|FunctionToolCallOutputFile|InputMessageContentInputAudio>
 */
final class ToolCallOutputObjects
{
    /**
     * @param  ResponseToolCallOutputTypes  $output
     * @return ResponseToolCallOutputReturnType
     */
    public static function parse(string|array $output): string|array
    {
        return is_array($output)
            ? array_map(
                fn (array $item): FunctionToolCallOutputText|FunctionToolCallOutputImage|FunctionToolCallOutputFile|InputMessageContentInputAudio => match ($item['type']) {
                    'input_text' => FunctionToolCallOutputText::from($item),
                    'input_image' => FunctionToolCallOutputImage::from($item),
                    'input_file' => FunctionToolCallOutputFile::from($item),
                    'input_audio' => InputMessageContentInputAudio::from($item),
                },
                $output,
            )
            : $output;
    }

    /**
     * @param  ResponseToolCallOutputReturnType  $output
     * @return ResponseToolCallOutputTypes
     */
    public static function toArray(string|array $output): string|array
    {
        return is_array($output)
            ? array_map(
                fn (FunctionToolCallOutputText|FunctionToolCallOutputImage|FunctionToolCallOutputFile|InputMessageContentInputAudio $item): array => $item->toArray(),
                $output,
            )
            : $output;
    }
}
