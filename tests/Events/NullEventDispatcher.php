<?php

use OpenAI\Events\NullEventDispatcher;
use Psr\EventDispatcher\EventDispatcherInterface;

it('is a PSR-14 event dispatcher', function () {
    expect(new NullEventDispatcher)->toBeInstanceOf(EventDispatcherInterface::class);
});

it('returns the given event untouched', function () {
    $event = (object) ['foo' => 'bar'];

    $result = (new NullEventDispatcher)->dispatch($event);

    expect($result)->toBe($event)
        ->foo->toBe('bar');
});
