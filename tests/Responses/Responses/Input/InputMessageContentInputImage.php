<?php

use OpenAI\Responses\Responses\Input\InputMessageContentInputImage;

test('from a file id', function () {
    $response = InputMessageContentInputImage::from([
        'type' => 'input_image',
        'detail' => 'auto',
        'file_id' => 'file_0d1b41da7cb4903a0069235a5089408196a847a8f3e7b4fb1c',
    ]);

    expect($response)
        ->fileId->toBe('file_0d1b41da7cb4903a0069235a5089408196a847a8f3e7b4fb1c')
        ->imageUrl->toBeNull();

    expect($response->toArray())
        ->toBe([
            'type' => 'input_image',
            'detail' => 'auto',
            'file_id' => 'file_0d1b41da7cb4903a0069235a5089408196a847a8f3e7b4fb1c',
            'image_url' => null,
        ]);
});

test('from an image url', function () {
    $response = InputMessageContentInputImage::from([
        'type' => 'input_image',
        'detail' => 'auto',
        'image_url' => 'https://example.com/image.png',
    ]);

    expect($response)
        ->fileId->toBeNull()
        ->imageUrl->toBe('https://example.com/image.png');
});
