<?php

use OpenAI\Responses\Threads\Runs\ThreadRunResponseIncompleteDetails;

test('from', function (): void {
    $result = ThreadRunResponseIncompleteDetails::from(threadRunWithIncompleteDetails()['incomplete_details']);
    expect($result)
        ->reason->toBe('Input tokens exceeded');
});

test('as array accessible', function (): void {
    $result = ThreadRunResponseIncompleteDetails::from(threadRunWithIncompleteDetails()['incomplete_details']);

    expect($result['reason'])
        ->toBe('Input tokens exceeded');
});

test('to array', function (): void {
    $result = ThreadRunResponseIncompleteDetails::from(threadRunWithIncompleteDetails()['incomplete_details']);

    expect($result->toArray())
        ->toBe(threadRunWithIncompleteDetails()['incomplete_details']);
});
