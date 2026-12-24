<?php

use OpenAI\Responses\Meta\MetaInformation;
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
use OpenAI\ValueObjects\Transporter\Response;

test('usage', function (string $method, string $endpoint, string $resultClass) {
    $parameters = ['start_time' => 1796256000, 'limit' => 2, 'group_by' => ['project_id']];
    $client = mockClient('GET', "organization/$endpoint", $parameters, Response::from(usageResource($method), metaHeaders()));

    $result = $client->usage()->{$method}($parameters);

    expect($result)
        ->toBeInstanceOf(UsageResponse::class)
        ->hasMore->toBeTrue()
        ->nextPage->toBe('page_AAAAAGdGxdEiJdKOAAAAAGcqsYA=')
        ->data->toHaveCount(2)
        ->and($result->data[0]->results[0])->toBeInstanceOf($resultClass)
        ->and($result->data[1]->results)->toBe([])
        ->and($result->meta())->toBeInstanceOf(MetaInformation::class);
})->with([
    ['completions', 'usage/completions', UsageCompletionsResult::class],
    ['decisions', 'usage/decisions', UsageDecisionsResult::class],
    ['embeddings', 'usage/embeddings', UsageEmbeddingsResult::class],
    ['moderations', 'usage/moderations', UsageModerationsResult::class],
    ['images', 'usage/images', UsageImagesResult::class],
    ['audioSpeeches', 'usage/audio_speeches', UsageAudioSpeechesResult::class],
    ['audioTranscriptions', 'usage/audio_transcriptions', UsageAudioTranscriptionsResult::class],
    ['vectorStores', 'usage/vector_stores', UsageVectorStoresResult::class],
    ['codeInterpreterSessions', 'usage/code_interpreter_sessions', UsageCodeInterpreterSessionsResult::class],
    ['fileSearchCalls', 'usage/file_search_calls', UsageFileSearchCallsResult::class],
    ['webSearchCalls', 'usage/web_search_calls', UsageWebSearchCallsResult::class],
    ['costs', 'costs', UsageCostsResult::class],
]);
