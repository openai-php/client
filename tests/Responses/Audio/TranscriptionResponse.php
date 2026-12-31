<?php

use OpenAI\Responses\Audio\Streaming\Logprobs;
use OpenAI\Responses\Audio\TranscriptionResponse;
use OpenAI\Responses\Audio\TranscriptionResponseSegment;
use OpenAI\Responses\Audio\TranscriptionResponseUsage;
use OpenAI\Responses\Audio\TranscriptionResponseWord;
use OpenAI\Responses\Meta\MetaInformation;

test('from json', function () {
    $transcription = TranscriptionResponse::from(audioTranscriptionJson(), meta());

    expect($transcription)
        ->toBeInstanceOf(TranscriptionResponse::class)
        ->task->toBeNull()
        ->language->toBeNull()
        ->duration->toBeNull()
        ->segments->toBeEmpty()
        ->words->toBeEmpty()
        ->text->toBe('Hello, how are you?')
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('from verbose json', function () {
    $transcription = TranscriptionResponse::from(audioTranscriptionVerboseJson(), meta());

    expect($transcription)
        ->toBeInstanceOf(TranscriptionResponse::class)
        ->task->toBe('transcribe')
        ->language->toBe('english')
        ->duration->toBe(2.95)
        ->segments->toBeArray()
        ->segments->toHaveCount(1)
        ->segments->each->toBeInstanceOf(TranscriptionResponseSegment::class)
        ->words->toBeArray()
        ->words->toHaveCount(4)
        ->words->each->toBeInstanceOf(TranscriptionResponseWord::class)
        ->text->toBe('Hello, how are you?')
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('from diarized json', function () {
    $transcription = TranscriptionResponse::from(audioTranscriptionDiarizedJson(), meta());

    expect($transcription)
        ->toBeInstanceOf(TranscriptionResponse::class)
        ->task->toBe('transcribe')
        ->language->toBe('english')
        ->duration->toBe(2.95)
        ->segments->toBeArray()
        ->segments->toHaveCount(1)
        ->segments->each->toBeInstanceOf(TranscriptionResponseSegment::class)
        ->words->toBeArray()
        ->words->toHaveCount(0)
        ->text->toBe('Hello, how are you?')
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('from json with languages, logprobs and token usage', function () {
    $attributes = [
        'text' => 'Hello',
        'languages' => [
            ['code' => 'en'],
        ],
        'logprobs' => [
            ['bytes' => [72, 101, 108, 108, 111], 'logprob' => -0.0123, 'token' => 'Hello'],
        ],
        'usage' => [
            'type' => 'tokens',
            'input_tokens' => 14,
            'input_token_details' => [
                'text_tokens' => 0,
                'audio_tokens' => 14,
            ],
            'output_tokens' => 45,
            'total_tokens' => 59,
        ],
    ];

    $transcription = TranscriptionResponse::from($attributes, meta());

    expect($transcription->toArray())
        ->toMatchArray($attributes)
        ->and($transcription)
        ->languages->toBe([['code' => 'en']])
        ->logprobs->toHaveCount(1)
        ->logprobs->each->toBeInstanceOf(Logprobs::class)
        ->usage->toBeInstanceOf(TranscriptionResponseUsage::class)
        ->usage->type->toBe('tokens')
        ->usage->inputTokens->toBe(14)
        ->usage->inputTokenDetails->textTokens->toBe(0)
        ->usage->inputTokenDetails->audioTokens->toBe(14)
        ->usage->outputTokens->toBe(45)
        ->usage->totalTokens->toBe(59)
        ->usage->seconds->toBeNull();
});

test('from json with a logprob without bytes', function () {
    $transcription = TranscriptionResponse::from([
        'text' => 'Hello',
        'logprobs' => [
            ['token' => 'Hello', 'logprob' => -0.0123],
        ],
    ], meta());

    expect($transcription->logprobs[0])
        ->token->toBe('Hello')
        ->bytes->toBe([]);
});

test('from verbose json with duration usage', function () {
    $attributes = [
        ...audioTranscriptionVerboseJson(),
        'usage' => [
            'type' => 'duration',
            'seconds' => 3.0,
        ],
    ];

    $transcription = TranscriptionResponse::from($attributes, meta());

    expect($transcription->toArray())
        ->toBe($attributes)
        ->and($transcription->usage)
        ->type->toBe('duration')
        ->seconds->toBe(3.0)
        ->totalTokens->toBeNull();
});

test('from json (Mistral)', function () {
    $transcription = TranscriptionResponse::from([
        'model' => 'voxtral-mini-2507',
        'text' => 'Hello',
        'language' => null,
        'segments' => [],
        'usage' => [
            'prompt_audio_seconds' => 203,
            'prompt_tokens' => 4,
            'total_tokens' => 3264,
            'completion_tokens' => 635,
        ],
    ], meta());

    expect($transcription)
        ->text->toBe('Hello')
        ->usage->type->toBeNull()
        ->usage->totalTokens->toBe(3264);
});

test('from text', function () {
    $transcription = TranscriptionResponse::from(audioTranscriptionText(), meta());

    expect($transcription)
        ->toBeInstanceOf(TranscriptionResponse::class)
        ->task->toBeNull()
        ->language->toBeNull()
        ->duration->toBeNull()
        ->segments->toBeEmpty()
        ->words->toBeEmpty()
        ->text->toBe('Hello, how are you?')
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('from srt', function () {
    $transcription = TranscriptionResponse::from(audioTranscriptionSrt(), meta());

    expect($transcription)
        ->toBeInstanceOf(TranscriptionResponse::class)
        ->task->toBeNull()
        ->language->toBeNull()
        ->duration->toBeNull()
        ->segments->toBeEmpty()
        ->words->toBeEmpty()
        ->text->toBe(<<<'SRT'
1
00:00:00,000 --> 00:00:04,000
Hello, how are you?

SRT
        )
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('from vtt', function () {
    $transcription = TranscriptionResponse::from(audioTranscriptionVtt(), meta());

    expect($transcription)
        ->toBeInstanceOf(TranscriptionResponse::class)
        ->task->toBeNull()
        ->language->toBeNull()
        ->duration->toBeNull()
        ->segments->toBeEmpty()
        ->words->toBeEmpty()
        ->text->toBe(<<<'VTT'
WEBVTT

00:00:00.000 --> 00:00:04.000
Hello, how are you?

VTT
        )
        ->meta()->toBeInstanceOf(MetaInformation::class);
});

test('as array accessible', function () {
    $transcription = TranscriptionResponse::from(audioTranscriptionJson(), meta());

    expect($transcription['text'])->toBe('Hello, how are you?');
});

test('to array', function () {
    $transcription = TranscriptionResponse::from(audioTranscriptionVerboseJson(), meta());

    expect($transcription->toArray())
        ->toBeArray()
        ->toBe(audioTranscriptionVerboseJson());
});

test('fake', function () {
    $response = TranscriptionResponse::fake();

    expect($response)
        ->language->toBe('english');
});

test('fake with override', function () {
    $response = TranscriptionResponse::fake([
        'language' => 'german',
    ]);

    expect($response)
        ->language->toBe('german');
});
