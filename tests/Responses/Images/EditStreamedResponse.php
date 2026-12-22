<?php

use OpenAI\Responses\Images\EditStreamedResponse;

test('fake', function (): void {
    $response = EditStreamedResponse::fake();

    expect($response->getIterator()->current())
        ->toBeInstanceOf(EditStreamedResponse::class)
        ->event->toBe('image_edit.partial_image');
});
