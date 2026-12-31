<?php

use OpenAI\Client;
use OpenAI\Exceptions\ErrorException;
use OpenAI\Exceptions\UnknownEventException;
use OpenAI\Resources\Resource;
use OpenAI\Responses\Meta\MetaInformation;

test('contracts')
    ->expect('OpenAI\Contracts')
    ->toOnlyUse([
        'OpenAI\ValueObjects',
        'OpenAI\Exceptions',
        'OpenAI\Resources',
        'Psr\Http\Message\ResponseInterface',
        'OpenAI\Responses',
    ])
    ->toBeInterfaces();

test('enums')
    ->expect('OpenAI\Enums')
    ->toBeEnums();

test('exceptions')
    ->expect('OpenAI\Exceptions')
    ->toOnlyUse([
        'Psr\Http\Client',
        'Psr\Http\Message\ResponseInterface',
    ])->toImplement(Throwable::class);

test('events')->expect('OpenAI\Events')->toOnlyUse([
    'OpenAI\Contracts',
    'OpenAI\ValueObjects',
    MetaInformation::class,
    'Psr\EventDispatcher\EventDispatcherInterface',
])->toBeFinal();

test('resources')->expect('OpenAI\Resources')->toOnlyUse([
    'OpenAI\Contracts',
    'OpenAI\Events',
    'OpenAI\ValueObjects',
    'OpenAI\Exceptions',
    'OpenAI\Responses',
]);

test('resources dispatch events')
    ->expect('OpenAI\Resources')
    ->classes()
    ->toExtend(Resource::class)
    ->ignoring(Resource::class);

test('responses')->expect('OpenAI\Responses')->toOnlyUse([
    'Http\Discovery\Psr17Factory',
    'OpenAI\Actions',
    'OpenAI\Enums',
    ErrorException::class,
    UnknownEventException::class,
    'OpenAI\Contracts',
    'OpenAI\Testing\Responses\Concerns',
    'Psr\Http\Message\ResponseInterface',
    'Psr\Http\Message\StreamInterface',
]);

test('value objects')->expect('OpenAI\ValueObjects')->toOnlyUse([
    'Http\Discovery\Psr17Factory',
    'Http\Message\MultipartStream\MultipartStreamBuilder',
    'Psr\Http\Message\RequestInterface',
    'Psr\Http\Message\StreamInterface',
    'Psr\Http\Message\UploadedFileInterface',
    'OpenAI\Enums',
    'OpenAI\Contracts',
    'OpenAI\Exceptions',
    MetaInformation::class,
]);

test('client')->expect(Client::class)->toOnlyUse([
    'OpenAI\Resources',
    'OpenAI\Contracts',
]);

test('openai')->expect('OpenAI')->toOnlyUse([
    'GuzzleHttp\Client',
    'GuzzleHttp\Exception\BadResponseException',
    'Http\Discovery\Psr17Factory',
    'Http\Discovery\Psr18ClientDiscovery',
    'Http\Message\MultipartStream\MultipartStreamBuilder',
    'OpenAI\Contracts',
    'OpenAI\Resources',
    'Psr\EventDispatcher\EventDispatcherInterface',
    'Psr\Http\Client',
    'Psr\Http\Message\RequestInterface',
    'Psr\Http\Message\ResponseInterface',
    'Psr\Http\Message\StreamInterface',
    'Psr\Http\Message\UploadedFileInterface',
])->ignoring('OpenAI\Testing');
