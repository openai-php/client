<?php

use OpenAI\Responses\Images\CreateResponse;
use OpenAI\Responses\Images\CreateResponseData;
use OpenAI\Responses\Images\ImageResponseSvgUsage;
use OpenAI\Responses\Images\ImageResponseUsage;
use OpenAI\Responses\Images\ImageResponseUsageInputTokensDetails;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Enums\OverrideStrategy;

test('from with url', function () {
    $response = CreateResponse::from(imageCreateWithUrl(), meta());

    expect($response)
        ->toBeInstanceOf(CreateResponse::class)
        ->created->toBe(1664136088)
        ->data->toBeArray()->toHaveCount(1)
        ->data->each->toBeInstanceOf(CreateResponseData::class)
        ->meta()->toBeInstanceOf(MetaInformation::class)
        ->usage->toBeNull()
        ->svgUsage->toBeNull();
});

test('as array accessible with url', function () {
    $response = CreateResponse::from(imageCreateWithUrl(), meta());

    expect($response['created'])->toBe(1664136088);

    foreach (array_keys(imageResponseMetadata()) as $key) {
        expect(isset($response[$key]))->toBeFalse();
    }
});

test('to array with url', function () {
    $response = CreateResponse::from(imageCreateWithUrl(), meta());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(imageCreateWithUrl());
});

test('from with b64_json', function () {
    $response = CreateResponse::from(imageCreateWithB46Json(), meta());

    expect($response)
        ->toBeInstanceOf(CreateResponse::class)
        ->created->toBe(1664136088)
        ->data->toBeArray()->toHaveCount(1)
        ->data->each->toBeInstanceOf(CreateResponseData::class)
        ->meta()->toBeInstanceOf(MetaInformation::class)
        ->usage->toBeNull();
});

test('as array accessible with b64_json', function () {
    $response = CreateResponse::from(imageCreateWithB46Json(), meta());

    expect($response['created'])->toBe(1664136088);
});

test('to array with b64_json', function () {
    $response = CreateResponse::from(imageCreateWithB46Json(), meta());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(imageCreateWithB46Json());
});

test('from with usage', function () {
    $response = CreateResponse::from(imageCreateWithUsage(), meta());

    expect($response)
        ->toBeInstanceOf(CreateResponse::class)
        ->created->toBe(1664136088)
        ->data->toBeArray()->toHaveCount(1)
        ->data->each->toBeInstanceOf(CreateResponseData::class)
        ->meta()->toBeInstanceOf(MetaInformation::class)
        ->usage->toBeInstanceOf(ImageResponseUsage::class)
        ->usage->totalTokens->toBe(100)
        ->usage->inputTokens->toBe(50)
        ->usage->outputTokens->toBe(50)
        ->usage->inputTokensDetails->toBeInstanceOf(ImageResponseUsageInputTokensDetails::class)
        ->usage->inputTokensDetails->textTokens->toBe(10)
        ->usage->inputTokensDetails->imageTokens->toBe(40);
});

test('from with doubao subset usage', function () {
    $response = CreateResponse::from(imageCreateWithDoubaoUsage(), meta());

    expect($response)
        ->toBeInstanceOf(CreateResponse::class)
        ->created->toBe(1664136088)
        ->data->toBeArray()->toHaveCount(1)
        ->data->each->toBeInstanceOf(CreateResponseData::class)
        ->meta()->toBeInstanceOf(MetaInformation::class)
        ->usage->toBeInstanceOf(ImageResponseUsage::class)
        ->usage->totalTokens->toBe(100)
        ->usage->inputTokens->toBeNull()
        ->usage->outputTokens->toBe(50)
        ->usage->inputTokensDetails->toBeNull();
});

test('to array with usage', function () {
    $response = CreateResponse::from(imageCreateWithUsage(), meta());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(imageCreateWithUsage());
});

test('from with SVG usage', function () {
    $svgUsage = [
        'model' => 'svg-author',
        'input_tokens' => 20,
        'output_tokens' => 30,
        'total_tokens' => 50,
        'reasoning_tokens' => 10,
    ];
    $attributes = [...imageCreateWithUsage(), 'svg_usage' => $svgUsage];
    $response = CreateResponse::from($attributes, meta());

    expect($response->svgUsage)
        ->toBeInstanceOf(ImageResponseSvgUsage::class)
        ->model->toBe('svg-author')
        ->inputTokens->toBe(20)
        ->outputTokens->toBe(30)
        ->totalTokens->toBe(50)
        ->reasoningTokens->toBe(10);

    expect($response->toArray())->toBe($attributes);
});

test('from with GPT Image metadata', function () {
    $attributes = [...imageCreateWithB46Json(), ...imageResponseMetadata()];
    $response = CreateResponse::from($attributes, meta());

    expect($response->toArray())->toBe($attributes);

    expect($response)
        ->background->toBe('opaque')
        ->outputFormat->toBe('png')
        ->quality->toBe('low')
        ->size->toBe('1024x1024')
        ->model->toBe('gpt-image-2.6-flare')
        ->safetyIdentifier->toBe('user-123');
});

test('fake with GPT Image metadata', function () {
    $attributes = [...imageCreateWithB46Json(), ...imageResponseMetadata()];
    $response = CreateResponse::fake($attributes, strategy: OverrideStrategy::Replace);

    expect($response->toArray())->toBe($attributes);
});

test('fake', function () {
    $response = CreateResponse::fake();

    expect($response['data'][0])
        ->url->toBe('https://openai.com/fake-image.png');
});

test('fake with override', function () {
    $response = CreateResponse::fake([
        'data' => [
            [
                'url' => 'https://openai.com/new-image.png',
                'revised_prompt' => 'the revised prompt',
            ],
        ],
    ]);

    expect($response['data'][0])
        ->url->toBe('https://openai.com/new-image.png')
        ->revised_prompt->toBe('the revised prompt');
});

test('fake with override of b64_json', function () {
    $response = CreateResponse::fake([
        'data' => [
            [
                'url' => '',
                'b64_json' => 'some-fake-b64-string',
            ],
        ],
    ]);

    expect($response['data'][0])
        ->b64_json->toBe('some-fake-b64-string');
});

test('from and to array with the edit state and the output token details', function () {
    $attributes = [
        'created' => 1766101010,
        'data' => [
            [
                'b64_json' => 'iVBORw0KGgoAAAAN...',
                'encrypted_edit_state' => 'gAAAAABrK8dO12...',
                'generation_id' => 'a89edf9a-6558-494c-afaf-997825349fb6',
            ],
        ],
        'usage' => [
            'total_tokens' => 126,
            'input_tokens' => 20,
            'output_tokens' => 106,
            'input_tokens_details' => ['text_tokens' => 20, 'image_tokens' => 0],
            'output_tokens_details' => ['text_tokens' => 0, 'image_tokens' => 106],
        ],
    ];

    $response = CreateResponse::from($attributes, meta());

    expect($response->data[0])
        ->encryptedEditState->toBe('gAAAAABrK8dO12...')
        ->generationId->toBe('a89edf9a-6558-494c-afaf-997825349fb6');

    expect($response->usage->outputTokensDetails)
        ->textTokens->toBe(0)
        ->imageTokens->toBe(106);

    expect($response->toArray())
        ->toBe($attributes);
});
