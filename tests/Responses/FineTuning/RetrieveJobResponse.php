<?php

use OpenAI\Responses\FineTuning\RetrieveJobResponse;
use OpenAI\Responses\FineTuning\RetrieveJobResponseError;
use OpenAI\Responses\FineTuning\RetrieveJobResponseHyperparameters;
use OpenAI\Responses\FineTuning\RetrieveJobResponseIntegration;
use OpenAI\Responses\FineTuning\RetrieveJobResponseIntegrationWandb;
use OpenAI\Responses\FineTuning\RetrieveJobResponseMethod;
use OpenAI\Responses\FineTuning\RetrieveJobResponseMethodDpo;
use OpenAI\Responses\FineTuning\RetrieveJobResponseMethodDpoHyperparameters;
use OpenAI\Responses\FineTuning\RetrieveJobResponseMethodReinforcement;
use OpenAI\Responses\FineTuning\RetrieveJobResponseMethodReinforcementHyperparameters;
use OpenAI\Responses\FineTuning\RetrieveJobResponseMethodSupervised;
use OpenAI\Responses\FineTuning\RetrieveJobResponseMethodSupervisedHyperparameters;
use OpenAI\Responses\Meta\MetaInformation;

test('from create response', function () {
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

test('from retrieve response', function () {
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

test('from retrieve response with missing hyperparameters', function () {
    $payload = fineTuningJobRetrieveResource();
    unset($payload['hyperparameters']);
    $result = RetrieveJobResponse::from($payload, meta());

    expect($result)
        ->toBeInstanceOf(RetrieveJobResponse::class)
        ->hyperparameters->toBeNull();
});

test('from retrieve response with null hyperparameters', function () {
    $payload = fineTuningJobRetrieveResource();
    $payload['hyperparameters'] = null;
    $result = RetrieveJobResponse::from($payload, meta());

    expect($result)
        ->toBeInstanceOf(RetrieveJobResponse::class)
        ->hyperparameters->toBeNull();
});

test('from a job that failed for a reason not tied to a parameter', function () {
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

test('from a job with an empty error', function (array $error) {
    $payload = fineTuningJobRetrieveResource();
    $payload['error'] = $error;

    expect(RetrieveJobResponse::from($payload, meta())->error)->toBeNull();
})->with([
    'no fields' => [[]],
    'null fields' => [['code' => null, 'param' => null, 'message' => null]],
]);

test('as array accessible', function () {
    $result = RetrieveJobResponse::from(fineTuningJobCreateResource(), meta());

    expect($result['id'])->toBe('ftjob-AF1WoRqd3aJAHsqc9NY7iL8F');
});

test('to array', function () {
    $result = RetrieveJobResponse::from(fineTuningJobRetrieveResource(), meta());

    expect($result->toArray())
        ->toBe(fineTuningJobRetrieveResource());
});

test('fake', function () {
    $response = RetrieveJobResponse::fake();

    expect($response)
        ->id->toBe('ftjob-AF1WoRqd3aJAHsqc9NY7iL8F');
});

test('fake with override', function () {
    $response = RetrieveJobResponse::fake([
        'id' => 'ft-1234',
    ]);

    expect($response)
        ->id->toBe('ft-1234');
});

test('fake with a DPO method override', function () {
    $method = ['type' => 'dpo', 'dpo' => ['hyperparameters' => ['beta' => 0.1]]];

    expect(RetrieveJobResponse::fake(['method' => $method])->toArray()['method'])->toBe($method);
});

test('fake with a seed override', function () {
    expect(RetrieveJobResponse::fake(['seed' => 7])->seed)->toBe(7);
});

test('round trips job details for each fine-tuning method', function (array $method, string $methodClass, string $hyperparametersClass) {
    $payload = fineTuningJobRetrieveResource() + [
        'seed' => 42,
        'estimated_finish' => 1692819500,
        'integrations' => [[
            'type' => 'wandb',
            'wandb' => [
                'project' => 'fine-tuning',
                'entity' => 'research',
                'name' => 'experiment',
                'tags' => ['test'],
            ],
        ]],
        'metadata' => ['experiment' => 'first'],
        'method' => $method,
    ];

    $result = RetrieveJobResponse::from($payload, meta());

    expect($result->toArray())->toBe($payload)
        ->and($result->seed)->toBe(42)
        ->and($result->estimatedFinish)->toBe(1692819500)
        ->and($result->metadata)->toBe(['experiment' => 'first'])
        ->and($result->integrations[0])->toBeInstanceOf(RetrieveJobResponseIntegration::class)
        ->and($result->integrations[0]->wandb)->toBeInstanceOf(RetrieveJobResponseIntegrationWandb::class)
        ->and($result->integrations[0]->wandb->project)->toBe('fine-tuning')
        ->and($result->method)->toBeInstanceOf(RetrieveJobResponseMethod::class)
        ->and($result->method->type)->toBe($method['type']);

    $configuration = $result->method->{$method['type']};

    expect($configuration)->toBeInstanceOf($methodClass)
        ->and($configuration->hyperparameters)->toBeInstanceOf($hyperparametersClass);
})->with([
    'supervised' => [
        ['type' => 'supervised', 'supervised' => ['hyperparameters' => [
            'batch_size' => 'auto',
            'learning_rate_multiplier' => 0.25,
            'n_epochs' => 3,
        ]]],
        RetrieveJobResponseMethodSupervised::class,
        RetrieveJobResponseMethodSupervisedHyperparameters::class,
    ],
    'dpo' => [
        ['type' => 'dpo', 'dpo' => ['hyperparameters' => [
            'batch_size' => 4,
            'beta' => 0.1,
            'learning_rate_multiplier' => 'auto',
            'n_epochs' => 'auto',
        ]]],
        RetrieveJobResponseMethodDpo::class,
        RetrieveJobResponseMethodDpoHyperparameters::class,
    ],
    'reinforcement' => [
        ['type' => 'reinforcement', 'reinforcement' => [
            'grader' => [
                'type' => 'string_check',
                'name' => 'exact',
                'input' => '{{sample.output_text}}',
                'reference' => '{{item.answer}}',
                'operation' => 'eq',
            ],
            'hyperparameters' => [
                'batch_size' => 8,
                'compute_multiplier' => 1.5,
                'eval_interval' => 'auto',
                'eval_samples' => 2,
                'learning_rate_multiplier' => 0.5,
                'n_epochs' => 1,
                'reasoning_effort' => 'medium',
            ],
        ]],
        RetrieveJobResponseMethodReinforcement::class,
        RetrieveJobResponseMethodReinforcementHyperparameters::class,
    ],
]);

test('omits missing or null job details', function (array $details) {
    $payload = fineTuningJobRetrieveResource();
    $result = RetrieveJobResponse::from($payload + $details, meta());

    expect($result->toArray())->toBe($payload)
        ->and($result->seed)->toBeNull()
        ->and($result->estimatedFinish)->toBeNull()
        ->and($result->integrations)->toBeNull()
        ->and($result->metadata)->toBeNull()
        ->and($result->method)->toBeNull();
})->with([
    'missing' => [[]],
    'null' => [[
        'seed' => null,
        'estimated_finish' => null,
        'integrations' => null,
        'metadata' => null,
        'method' => null,
    ]],
]);

test('keeps zero and empty job details', function () {
    $payload = fineTuningJobRetrieveResource() + [
        'seed' => 0,
        'integrations' => [],
        'metadata' => [],
    ];

    expect(RetrieveJobResponse::from($payload, meta())->toArray())->toBe($payload);
});

test('omits null nested job details and keeps empty nested objects', function () {
    $job = fineTuningJobRetrieveResource();
    $payload = $job + [
        'integrations' => [[
            'type' => 'wandb',
            'wandb' => ['project' => 'fine-tuning', 'entity' => null, 'tags' => []],
        ]],
        'method' => [
            'type' => 'dpo',
            'supervised' => null,
            'dpo' => ['hyperparameters' => ['batch_size' => null, 'beta' => null]],
            'reinforcement' => null,
        ],
    ];

    expect(RetrieveJobResponse::from($payload, meta())->toArray())->toBe($job + [
        'integrations' => [[
            'type' => 'wandb',
            'wandb' => ['project' => 'fine-tuning', 'tags' => []],
        ]],
        'method' => ['type' => 'dpo', 'dpo' => ['hyperparameters' => []]],
    ]);
});

test('keeps a method when its hyperparameters are missing or null', function (array $configuration) {
    $job = fineTuningJobRetrieveResource();
    $payload = $job + ['method' => ['type' => 'supervised', 'supervised' => $configuration]];

    expect(RetrieveJobResponse::from($payload, meta())->toArray())->toBe(
        $job + ['method' => ['type' => 'supervised', 'supervised' => []]],
    );
})->with([
    'missing' => [[]],
    'null' => [['hyperparameters' => null]],
]);
