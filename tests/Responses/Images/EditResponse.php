<?php

use OpenAI\Responses\Images\EditResponse;
use OpenAI\Responses\Images\EditResponseData;
use OpenAI\Responses\Images\ImageResponseSvgUsage;
use OpenAI\Responses\Images\ImageResponseUsage;
use OpenAI\Responses\Images\ImageResponseUsageInputTokensDetails;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Enums\OverrideStrategy;

test('from with url', function () {
    $response = EditResponse::from(imageEditWithUrl(), meta());

    expect($response)
        ->toBeInstanceOf(EditResponse::class)
        ->created->toBe(1664136088)
        ->data->toBeArray()->toHaveCount(1)
        ->data->each->toBeInstanceOf(EditResponseData::class)
        ->meta()->toBeInstanceOf(MetaInformation::class)
        ->usage->toBeNull()
        ->svgUsage->toBeNull();
});

test('as array accessible with url', function () {
    $response = EditResponse::from(imageEditWithUrl(), meta());

    expect($response['created'])->toBe(1664136088);

    foreach (array_keys(imageResponseMetadata()) as $key) {
        expect(isset($response[$key]))->toBeFalse();
    }
});

test('to array with url', function () {
    $response = EditResponse::from(imageEditWithUrl(), meta());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(imageEditWithUrl());
});

test('from with b64_json', function () {
    $response = EditResponse::from(imageEditWithB46Json(), meta());

    expect($response)
        ->toBeInstanceOf(EditResponse::class)
        ->created->toBe(1664136088)
        ->data->toBeArray()->toHaveCount(1)
        ->data->each->toBeInstanceOf(EditResponseData::class)
        ->meta()->toBeInstanceOf(MetaInformation::class)
        ->usage->toBeNull();
});

test('as array accessible with b64_json', function () {
    $response = EditResponse::from(imageEditWithB46Json(), meta());

    expect($response['created'])->toBe(1664136088);
});

test('to array with b64_json', function () {
    $response = EditResponse::from(imageEditWithB46Json(), meta());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(imageEditWithB46Json());
});

test('from with usage', function () {
    $response = EditResponse::from(imageEditWithUsage(), meta());

    expect($response)
        ->toBeInstanceOf(EditResponse::class)
        ->created->toBe(1664136088)
        ->data->toBeArray()->toHaveCount(1)
        ->data->each->toBeInstanceOf(EditResponseData::class)
        ->meta()->toBeInstanceOf(MetaInformation::class)
        ->usage->toBeInstanceOf(ImageResponseUsage::class)
        ->usage->totalTokens->toBe(100)
        ->usage->inputTokens->toBe(50)
        ->usage->outputTokens->toBe(50)
        ->usage->inputTokensDetails->toBeInstanceOf(ImageResponseUsageInputTokensDetails::class)
        ->usage->inputTokensDetails->textTokens->toBe(10)
        ->usage->inputTokensDetails->imageTokens->toBe(40);
});

test('from with doubao usage', function () {
    $response = EditResponse::from(imageEditWithDoubaoUsage(), meta());

    expect($response)
        ->toBeInstanceOf(EditResponse::class)
        ->created->toBe(1664136088)
        ->data->toBeArray()->toHaveCount(1)
        ->data->each->toBeInstanceOf(EditResponseData::class)
        ->meta()->toBeInstanceOf(MetaInformation::class)
        ->usage->toBeInstanceOf(ImageResponseUsage::class)
        ->usage->totalTokens->toBe(100)
        ->usage->outputTokens->toBe(50)
        ->usage->inputTokensDetails->toBeNull();
});

test('to array with usage', function () {
    $response = EditResponse::from(imageEditWithUsage(), meta());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(imageEditWithUsage());
});

test('from with SVG usage', function () {
    $svgUsage = [
        'model' => 'svg-author',
        'input_tokens' => 20,
        'output_tokens' => 30,
        'total_tokens' => 50,
        'reasoning_tokens' => 10,
    ];
    $attributes = [...imageEditWithUsage(), 'svg_usage' => $svgUsage];
    $response = EditResponse::from($attributes, meta());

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
    $attributes = [...imageEditWithB46Json(), ...imageResponseMetadata()];
    $response = EditResponse::from($attributes, meta());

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
    $attributes = [...imageEditWithB46Json(), ...imageResponseMetadata()];
    $response = EditResponse::fake($attributes, strategy: OverrideStrategy::Replace);

    expect($response->toArray())->toBe($attributes);
});

test('fake', function () {
    $response = EditResponse::fake();

    expect($response['data'][0])
        ->url->toBe('https://openai.com/fake-image.png');
});

test('fake with override', function () {
    $response = EditResponse::fake([
        'data' => [
            [
                'url' => 'https://openai.com/new-image.png',
            ],
        ],
    ]);

    expect($response['data'][0])
        ->url->toBe('https://openai.com/new-image.png');
});

test('from and to array with the edit state and the output token details', function () {
    $attributes = [
        'created' => 1766101010,
        'data' => [
            [
                'b64_json' => 'iVBORw0KGgoAAAAN...',
                'encrypted_edit_state' => 'gAAAAABrK8dO12...',
                'generation_id' => '7e29f154-1880-4ca9-bb65-414261b370c0',
            ],
        ],
        'usage' => [
            'total_tokens' => 462,
            'input_tokens' => 20,
            'output_tokens' => 442,
            'input_tokens_details' => ['text_tokens' => 20, 'image_tokens' => 0],
            'output_tokens_details' => ['text_tokens' => 170, 'image_tokens' => 272],
        ],
    ];

    $response = EditResponse::from($attributes, meta());

    expect($response->data[0])
        ->encryptedEditState->toBe('gAAAAABrK8dO12...')
        ->generationId->toBe('7e29f154-1880-4ca9-bb65-414261b370c0');

    expect($response->usage->outputTokensDetails)
        ->textTokens->toBe(170)
        ->imageTokens->toBe(272);

    expect($response->toArray())
        ->toBe($attributes);
});
