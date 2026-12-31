<?php

use OpenAI\Responses\Responses\Output\OutputImageGenerationToolCall;

test('from', function () {
    $response = OutputImageGenerationToolCall::from(outputImageGenerationToolCall());

    expect($response)
        ->toBeInstanceOf(OutputImageGenerationToolCall::class)
        ->id->toBe('ig_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->result->toBe('iVBORw0KGgoAAAAN...')
        ->status->toBe('completed')
        ->type->toBe('image_generation_call')
        ->action->toBe('generate')
        ->background->toBe('opaque')
        ->outputFormat->toBe('webp')
        ->quality->toBe('high')
        ->revisedPrompt->toBe('This is a revised prompt.')
        ->size->toBe('1536x1024')
        ->error->toBeNull();
});

test('as array accessible', function () {
    $response = OutputImageGenerationToolCall::from(outputImageGenerationToolCall());

    expect($response['id'])->toBe('ig_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->and($response['result'])->toBe('iVBORw0KGgoAAAAN...')
        ->and($response['status'])->toBe('completed')
        ->and($response['type'])->toBe('image_generation_call')
        ->and($response['action'])->toBe('generate')
        ->and($response['background'])->toBe('opaque')
        ->and($response['output_format'])->toBe('webp')
        ->and($response['quality'])->toBe('high')
        ->and($response['revised_prompt'])->toBe('This is a revised prompt.')
        ->and($response['size'])->toBe('1536x1024');
});

test('to array', function () {
    $response = OutputImageGenerationToolCall::from(outputImageGenerationToolCall());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(outputImageGenerationToolCall());
});

test('from a call that was blocked by moderation', function () {
    $payload = [
        ...outputImageGenerationToolCall(),
        'result' => null,
        'status' => 'failed',
        'error' => [
            'code' => 'moderation_blocked',
            'message' => 'Your request was rejected by the safety system.',
            'param' => 'input[0]',
            'type' => 'image_generation_user_error',
            'moderation_details' => [
                'categories' => ['violence'],
                'moderation_stage' => 'input',
            ],
        ],
    ];

    $response = OutputImageGenerationToolCall::from($payload);

    expect($response)
        ->result->toBeNull()
        ->status->toBe('failed')
        ->error->code->toBe('moderation_blocked')
        ->error->message->toBe('Your request was rejected by the safety system.')
        ->error->param->toBe('input[0]')
        ->error->type->toBe('image_generation_user_error')
        ->error->moderationDetails->toBe(['categories' => ['violence'], 'moderation_stage' => 'input']);

    expect($response->toArray())->toBe($payload);
});

test('from an error without moderation details', function () {
    $error = ['code' => null, 'message' => 'The image could not be generated.', 'param' => null, 'type' => 'server_error'];

    $response = OutputImageGenerationToolCall::from([...outputImageGenerationToolCall(), 'error' => $error]);

    expect($response->error)
        ->code->toBeNull()
        ->moderationDetails->toBeNull();

    expect($response->toArray()['error'])->toBe($error);
});
