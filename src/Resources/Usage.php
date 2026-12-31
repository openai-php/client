<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\Resources\UsageContract;
use OpenAI\Responses\Usage\UsageAudioSpeechesResult;
use OpenAI\Responses\Usage\UsageAudioTranscriptionsResult;
use OpenAI\Responses\Usage\UsageCodeInterpreterSessionsResult;
use OpenAI\Responses\Usage\UsageCompletionsResult;
use OpenAI\Responses\Usage\UsageCostsResult;
use OpenAI\Responses\Usage\UsageDecisionsResult;
use OpenAI\Responses\Usage\UsageEmbeddingsResult;
use OpenAI\Responses\Usage\UsageFileSearchCallsResult;
use OpenAI\Responses\Usage\UsageImagesResult;
use OpenAI\Responses\Usage\UsageModerationsResult;
use OpenAI\Responses\Usage\UsageResponse;
use OpenAI\Responses\Usage\UsageVectorStoresResult;
use OpenAI\Responses\Usage\UsageWebSearchCallsResult;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\Response;

/**
 * @phpstan-import-type UsageResponseType from UsageResponse
 */
final class Usage extends Resource implements UsageContract
{
    /**
     * Get the tokens used by the chat completions, responses and other text generation requests, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/completions
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageCompletionsResult>
     */
    public function completions(array $parameters): UsageResponse
    {
        /** @var UsageResponse<UsageCompletionsResult> */
        return $this->list('usage/completions', $parameters);
    }

    /**
     * Get the tokens used by the Decisions API, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/decisions
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageDecisionsResult>
     */
    public function decisions(array $parameters): UsageResponse
    {
        /** @var UsageResponse<UsageDecisionsResult> */
        return $this->list('usage/decisions', $parameters);
    }

    /**
     * Get the tokens used for embeddings, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/embeddings
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageEmbeddingsResult>
     */
    public function embeddings(array $parameters): UsageResponse
    {
        /** @var UsageResponse<UsageEmbeddingsResult> */
        return $this->list('usage/embeddings', $parameters);
    }

    /**
     * Get the tokens used for moderations, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/moderations
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageModerationsResult>
     */
    public function moderations(array $parameters): UsageResponse
    {
        /** @var UsageResponse<UsageModerationsResult> */
        return $this->list('usage/moderations', $parameters);
    }

    /**
     * Get the number of images that were processed, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/images
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageImagesResult>
     */
    public function images(array $parameters): UsageResponse
    {
        /** @var UsageResponse<UsageImagesResult> */
        return $this->list('usage/images', $parameters);
    }

    /**
     * Get the number of characters that were turned into speech, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/audio_speeches
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageAudioSpeechesResult>
     */
    public function audioSpeeches(array $parameters): UsageResponse
    {
        /** @var UsageResponse<UsageAudioSpeechesResult> */
        return $this->list('usage/audio_speeches', $parameters);
    }

    /**
     * Get the seconds of audio that were transcribed, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/audio_transcriptions
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageAudioTranscriptionsResult>
     */
    public function audioTranscriptions(array $parameters): UsageResponse
    {
        /** @var UsageResponse<UsageAudioTranscriptionsResult> */
        return $this->list('usage/audio_transcriptions', $parameters);
    }

    /**
     * Get the storage used by the vector stores, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/vector_stores
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageVectorStoresResult>
     */
    public function vectorStores(array $parameters): UsageResponse
    {
        /** @var UsageResponse<UsageVectorStoresResult> */
        return $this->list('usage/vector_stores', $parameters);
    }

    /**
     * Get the number of code interpreter sessions, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/code_interpreter_sessions
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageCodeInterpreterSessionsResult>
     */
    public function codeInterpreterSessions(array $parameters): UsageResponse
    {
        /** @var UsageResponse<UsageCodeInterpreterSessionsResult> */
        return $this->list('usage/code_interpreter_sessions', $parameters);
    }

    /**
     * Get the number of file search calls, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/file_search_calls
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageFileSearchCallsResult>
     */
    public function fileSearchCalls(array $parameters): UsageResponse
    {
        /** @var UsageResponse<UsageFileSearchCallsResult> */
        return $this->list('usage/file_search_calls', $parameters);
    }

    /**
     * Get the number of web search calls, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/web_search_calls
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageWebSearchCallsResult>
     */
    public function webSearchCalls(array $parameters): UsageResponse
    {
        /** @var UsageResponse<UsageWebSearchCallsResult> */
        return $this->list('usage/web_search_calls', $parameters);
    }

    /**
     * Get the costs of the organization, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/costs
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageCostsResult>
     */
    public function costs(array $parameters): UsageResponse
    {
        /** @var UsageResponse<UsageCostsResult> */
        return $this->list('costs', $parameters);
    }

    /**
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageAudioSpeechesResult|UsageAudioTranscriptionsResult|UsageCodeInterpreterSessionsResult|UsageCompletionsResult|UsageCostsResult|UsageDecisionsResult|UsageEmbeddingsResult|UsageFileSearchCallsResult|UsageImagesResult|UsageModerationsResult|UsageVectorStoresResult|UsageWebSearchCallsResult>
     */
    private function list(string $endpoint, array $parameters): UsageResponse
    {
        $payload = Payload::list("organization/$endpoint", $parameters);

        /** @var Response<UsageResponseType> $response */
        $response = $this->transporter->requestObject($payload);

        return $this->handled($payload, UsageResponse::from($response->data(), $response->meta()));
    }
}
