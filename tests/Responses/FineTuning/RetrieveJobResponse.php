<?php

use OpenAI\Responses\FineTuning\RetrieveJobResponse;
use OpenAI\Responses\FineTuning\RetrieveJobResponseError;
use OpenAI\Responses\FineTuning\RetrieveJobResponseHyperparameters;
use OpenAI\Responses\Meta\MetaInformation;

test('from create response', function (): void {
    $result = RetrieveJobResponse::from(fineTuningJobCreateResource(), meta());

    expect($result)
        ->toBeInstanceOf(RetrieveJobResponse::class)
        ->id->toBe('ftjob-AF1WoRqd3aJAHsqc9NY7iL8F')
        ->object->toBe('fine_tuning.job')
        ->model->toBe('gpt-3.5-turbo-0613')
        ->createdAt->toBe(1614807352)
        ->finishedAt->toBeNull()
        ->fineTunedModel->toBeNull()
        ->hyperparameters->toBeInstanceOf(RetrieveJobResponseHyperparameters::class)
        ->organizationId->toBe('org-jwe45798ASN82s')
        ->resultFiles->toBeArray()->toBeEmpty()
        ->status->toBe('created')
        ->validationFile->toBeNull()
        ->trainingFile->toBe('file-abc123')
        ->trainedTokens->toBeNull()
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('from retrieve response', function (): void {
    $result = RetrieveJobResponse::from(fineTuningJobRetrieveResource(), meta());

    expect($result)
        ->toBeInstanceOf(RetrieveJobResponse::class)
        ->id->toBe('ftjob-AF1WoRqd3aJAHsqc9NY7iL8F')
        ->object->toBe('fine_tuning.job')
        ->model->toBe('gpt-3.5-turbo-0613')
        ->createdAt->toBe(1614807352)
        ->finishedAt->toBe(1692819450)
        ->fineTunedModel->toBe('ft:gpt-3.5-turbo-0613:jwe-dev::7qnxQ0sQ')
        ->hyperparameters->toBeInstanceOf(RetrieveJobResponseHyperparameters::class)
        ->organizationId->toBe('org-jwe45798ASN82s')
        ->resultFiles->toBeArray()->toHaveCount(1)
        ->resultFiles->{0}->toBe('file-1bl05WrhsKDDEdg8XSP617QF')
        ->status->toBe('succeeded')
        ->validationFile->toBeNull()
        ->trainingFile->toBe('file-abc123')
        ->trainedTokens->toBe(5049)
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('from retrieve response with missing hyperparameters', function (): void {
    $payload = fineTuningJobRetrieveResource();
    unset($payload['hyperparameters']);
    $result = RetrieveJobResponse::from($payload, meta());

    expect($result)
        ->toBeInstanceOf(RetrieveJobResponse::class)
        ->hyperparameters->toBeNull();
});

test('from retrieve response with null hyperparameters', function (): void {
    $payload = fineTuningJobRetrieveResource();
    $payload['hyperparameters'] = null;
    $result = RetrieveJobResponse::from($payload, meta());

    expect($result)
        ->toBeInstanceOf(RetrieveJobResponse::class)
        ->hyperparameters->toBeNull();
});

test('from a job that failed for a reason not tied to a parameter', function (): void {
    $payload = fineTuningFailedJobRetrieveResource();
    $payload['error'] = ['code' => 'server_error', 'param' => null, 'message' => 'The job failed due to an internal error.'];
    $result = RetrieveJobResponse::from($payload, meta());

    expect($result)
        ->status->toBe('failed')
        ->error->toBeInstanceOf(RetrieveJobResponseError::class)
        ->error->code->toBe('server_error')
        ->error->param->toBeNull()
        ->error->message->toBe('The job failed due to an internal error.');

    unset($payload['error']['param']);

    expect(RetrieveJobResponse::from($payload, meta())->error)
        ->code->toBe('server_error')
        ->param->toBeNull();
});

test('from a job with an empty error', function (array $error): void {
    $payload = fineTuningJobRetrieveResource();
    $payload['error'] = $error;

    expect(RetrieveJobResponse::from($payload, meta())->error)->toBeNull();
})->with([
    'no fields' => [[]],
    'null fields' => [['code' => null, 'param' => null, 'message' => null]],
]);

test('as array accessible', function (): void {
    $result = RetrieveJobResponse::from(fineTuningJobCreateResource(), meta());

    expect($result['id'])->toBe('ftjob-AF1WoRqd3aJAHsqc9NY7iL8F');
});

test('to array', function (): void {
    $result = RetrieveJobResponse::from(fineTuningJobRetrieveResource(), meta());

    expect($result->toArray())
        ->toBe(fineTuningJobRetrieveResource());
});

test('fake', function (): void {
    $response = RetrieveJobResponse::fake();

    expect($response)
        ->id->toBe('ftjob-AF1WoRqd3aJAHsqc9NY7iL8F');
});

test('fake with override', function (): void {
    $response = RetrieveJobResponse::fake([
        'id' => 'ft-1234',
    ]);

    expect($response)
        ->id->toBe('ft-1234');
});
