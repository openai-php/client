<?php

declare(strict_types=1);

namespace OpenAI\Contracts\Resources;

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

interface UsageContract
{
    /**
     * Get the tokens used by the chat completions, responses and other text generation requests, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/completions
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageCompletionsResult>
     */
    public function completions(array $parameters): UsageResponse;

    /**
     * Get the tokens used by the Decisions API, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/decisions
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageDecisionsResult>
     */
    public function decisions(array $parameters): UsageResponse;

    /**
     * Get the tokens used for embeddings, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/embeddings
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageEmbeddingsResult>
     */
    public function embeddings(array $parameters): UsageResponse;

    /**
     * Get the tokens used for moderations, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/moderations
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageModerationsResult>
     */
    public function moderations(array $parameters): UsageResponse;

    /**
     * Get the number of images that were processed, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/images
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageImagesResult>
     */
    public function images(array $parameters): UsageResponse;

    /**
     * Get the number of characters that were turned into speech, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/audio_speeches
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageAudioSpeechesResult>
     */
    public function audioSpeeches(array $parameters): UsageResponse;

    /**
     * Get the seconds of audio that were transcribed, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/audio_transcriptions
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageAudioTranscriptionsResult>
     */
    public function audioTranscriptions(array $parameters): UsageResponse;

    /**
     * Get the storage used by the vector stores, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/vector_stores
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageVectorStoresResult>
     */
    public function vectorStores(array $parameters): UsageResponse;

    /**
     * Get the number of code interpreter sessions, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/code_interpreter_sessions
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageCodeInterpreterSessionsResult>
     */
    public function codeInterpreterSessions(array $parameters): UsageResponse;

    /**
     * Get the number of file search calls, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/file_search_calls
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageFileSearchCallsResult>
     */
    public function fileSearchCalls(array $parameters): UsageResponse;

    /**
     * Get the number of web search calls, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/web_search_calls
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageWebSearchCallsResult>
     */
    public function webSearchCalls(array $parameters): UsageResponse;

    /**
     * Get the costs of the organization, in time buckets.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage/methods/costs
     *
     * @param  array<string, mixed>  $parameters
     * @return UsageResponse<UsageCostsResult>
     */
    public function costs(array $parameters): UsageResponse;
}
