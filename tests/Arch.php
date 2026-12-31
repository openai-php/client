<?php

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\BadResponseException;
use Http\Discovery\Psr17Factory;
use Http\Discovery\Psr18ClientDiscovery;
use Http\Message\MultipartStream\MultipartStreamBuilder;
use OpenAI\Client;
use OpenAI\Exceptions\ErrorException;
use OpenAI\Exceptions\UnknownEventException;
use OpenAI\Resources\Resource;
use OpenAI\Responses\Meta\MetaInformation;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;
use Psr\Http\Message\UploadedFileInterface;

test('contracts')
    ->expect('OpenAI\Contracts')
    ->toOnlyUse([
        'OpenAI\ValueObjects',
        'OpenAI\Exceptions',
        'OpenAI\Resources',
        ResponseInterface::class,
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
        ResponseInterface::class,
    ])->toImplement(Throwable::class);

test('events')->expect('OpenAI\Events')->toOnlyUse([
    'OpenAI\Contracts',
    'OpenAI\ValueObjects',
    MetaInformation::class,
    EventDispatcherInterface::class,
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
    Psr17Factory::class,
    'OpenAI\Actions',
    'OpenAI\Enums',
    ErrorException::class,
    UnknownEventException::class,
    'OpenAI\Contracts',
    'OpenAI\Testing\Responses\Concerns',
    ResponseInterface::class,
    StreamInterface::class,
]);

test('value objects')->expect('OpenAI\ValueObjects')->toOnlyUse([
    Psr17Factory::class,
    MultipartStreamBuilder::class,
    RequestInterface::class,
    StreamInterface::class,
    UploadedFileInterface::class,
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
    GuzzleClient::class,
    BadResponseException::class,
    Psr17Factory::class,
    Psr18ClientDiscovery::class,
    MultipartStreamBuilder::class,
    'OpenAI\Contracts',
    'OpenAI\Resources',
    EventDispatcherInterface::class,
    'Psr\Http\Client',
    RequestInterface::class,
    ResponseInterface::class,
    StreamInterface::class,
    UploadedFileInterface::class,
])->ignoring('OpenAI\Testing');
