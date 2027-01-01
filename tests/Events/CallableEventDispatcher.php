<?php

use OpenAI\Events\CallableEventDispatcher;
use Psr\EventDispatcher\EventDispatcherInterface;

it('is a PSR-14 event dispatcher', function () {
    expect(new CallableEventDispatcher(fn (object $event): null => null))->toBeInstanceOf(EventDispatcherInterface::class);
});

it('hands the event to the callback and returns it untouched', function () {
    $received = [];
    $event = new stdClass;

    $dispatcher = new CallableEventDispatcher(function (object $event) use (&$received): string {
        $received[] = $event;

        return 'ignored';
    });

    expect($dispatcher->dispatch($event))->toBe($event)
        ->and($received)->toBe([$event]);
});

it('lets exceptions of the callback bubble up', function () {
    (new CallableEventDispatcher(fn (object $event): never => throw new RuntimeException('Listener failed.')))->dispatch(new stdClass);
})->throws(RuntimeException::class, 'Listener failed.');
