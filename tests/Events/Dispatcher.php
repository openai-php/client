<?php

use OpenAI\Contracts\DispatcherContract;
use OpenAI\Events\Dispatcher;
use Psr\EventDispatcher\EventDispatcherInterface;

it('implements the dispatcher contract', function () {
    expect(new Dispatcher(recordingDispatcher()))->toBeInstanceOf(DispatcherContract::class);
});

it('forwards the event to the PSR-14 event dispatcher', function () {
    $psr = recordingDispatcher();
    $event = new stdClass;

    (new Dispatcher($psr))->dispatch($event);

    expect($psr->events)->toBe([$event]);
});

it('forwards each event exactly once', function () {
    $event = new stdClass;

    $psr = Mockery::mock(EventDispatcherInterface::class);
    $psr->shouldReceive('dispatch')->once()->with($event)->andReturn($event);

    (new Dispatcher($psr))->dispatch($event);
});

it('lets exceptions of the PSR-14 event dispatcher bubble up', function () {
    $psr = Mockery::mock(EventDispatcherInterface::class);
    $psr->shouldReceive('dispatch')->andThrow(new RuntimeException('Listener failed.'));

    (new Dispatcher($psr))->dispatch(new stdClass);
})->throws(RuntimeException::class, 'Listener failed.');
