<?php

use OpenAI\Responses\Responses\Tool\VideoReadTool;

test('from', function () {
    $response = VideoReadTool::from(toolVideoRead());

    expect($response)
        ->toBeInstanceOf(VideoReadTool::class)
        ->type->toBe('video_read')
        ->execution->toBe('server');
});

test('as array accessible', function () {
    $response = VideoReadTool::from(toolVideoRead());

    expect($response['execution'])->toBe('server');
});

test('to array', function () {
    $response = VideoReadTool::from(toolVideoRead());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(toolVideoRead());
});

test('fake', function () {
    $response = VideoReadTool::fake();

    expect($response)
        ->toBeInstanceOf(VideoReadTool::class)
        ->type->toBe('video_read')
        ->execution->toBe('server');
});
