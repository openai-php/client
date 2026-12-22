<?php

use OpenAI\Exceptions\InvalidArgumentException;
use OpenAI\ValueObjects\ResourceUri;

it('rejects a traversal sequence in the resource id', function (): void {
    expect(fn (): ResourceUri => ResourceUri::delete('models', '../../organization/invites'))
        ->toThrow(InvalidArgumentException::class, 'Resource URI segments must not contain relative path references.');
});

it('rejects a traversal sequence for every id bearing factory', function (string $factory): void {
    expect(fn () => ResourceUri::{$factory}('files', '..'))
        ->toThrow(InvalidArgumentException::class);
})->with(['modify', 'retrieveContent', 'cancel', 'delete']);

it('rejects a traversal sequence passed to retrieve', function (): void {
    expect(fn (): ResourceUri => ResourceUri::retrieve('files', '..', ''))
        ->toThrow(InvalidArgumentException::class);
});

it('rejects a traversal sequence in an interpolated parent id', function (): void {
    $vectorStoreId = '../..';

    expect(fn (): ResourceUri => ResourceUri::retrieve("vector_stores/{$vectorStoreId}/files", 'file-123', ''))
        ->toThrow(InvalidArgumentException::class);
});

it('rejects a traversal sequence in the resource itself', function (string $factory): void {
    expect(fn () => ResourceUri::{$factory}('threads/../models'))
        ->toThrow(InvalidArgumentException::class);
})->with(['create', 'upload', 'list']);

it('rejects a single dot segment', function (): void {
    expect(fn (): ResourceUri => ResourceUri::delete('models', '.'))
        ->toThrow(InvalidArgumentException::class);
});

it('leaves a fine tuned model id untouched', function (): void {
    expect(ResourceUri::delete('models', 'ft:gpt-4o-mini-2024-07-18:acme::ABC123')->toString())
        ->toBe('models/ft:gpt-4o-mini-2024-07-18:acme::ABC123');
});

it('leaves a suffix carrying a query string untouched', function (): void {
    expect(ResourceUri::retrieve('fine-tunes', 'ft-AF1WoRqd3aJ', '/events?stream=true')->toString())
        ->toBe('fine-tunes/ft-AF1WoRqd3aJ/events?stream=true');
});

it('allows dots inside a segment', function (): void {
    expect(ResourceUri::retrieve('models', 'gpt-3.5-turbo', '')->toString())
        ->toBe('models/gpt-3.5-turbo');
});

it('allows a nested resource', function (): void {
    expect(ResourceUri::retrieve('vector_stores/vs-123/files', 'file-456', '')->toString())
        ->toBe('vector_stores/vs-123/files/file-456');
});

it('rejects a percent-encoded traversal sequence', function (string $id): void {
    expect(fn (): ResourceUri => ResourceUri::delete('models', $id))
        ->toThrow(InvalidArgumentException::class);
})->with([
    '%2e%2e/files/file-victim',
    '%2E%2E/files/file-victim',
    '.%2e/files/file-victim',
    '%2e./files/file-victim',
    '%2e',
    'x%2f..%2ffiles',
    '..\\files\\file-victim',
    '..#fragment',
]);

it('rejects a percent-encoded traversal sequence in the resource itself', function (): void {
    expect(fn (): ResourceUri => ResourceUri::list('threads/%2e%2e/models'))
        ->toThrow(InvalidArgumentException::class);
});

it('leaves a double-encoded dot segment untouched', function (): void {
    expect(ResourceUri::delete('models', '%252e%252e')->toString())
        ->toBe('models/%252e%252e');
});
