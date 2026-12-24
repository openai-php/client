<?php

declare(strict_types=1);

namespace OpenAI\ValueObjects;

use Psr\Http\Message\StreamInterface;

/**
 * A file to upload under an explicit name, for contents that carry no name of their own (a string, a temporary stream).
 */
final readonly class File
{
    /**
     * Creates a new File value object.
     *
     * @param  string|resource|StreamInterface  $contents
     */
    private function __construct(
        public mixed $contents,
        public string $filename,
    ) {
        // ..
    }

    /**
     * Creates a new File value object from the given contents and name.
     *
     * @param  string|resource|StreamInterface  $contents
     */
    public static function from(mixed $contents, string $filename): self
    {
        return new self($contents, $filename);
    }
}
