<?php

declare(strict_types=1);

namespace OpenAI\ValueObjects;

use InvalidArgumentException;
use Psr\Http\Message\StreamInterface;
use Psr\Http\Message\UploadedFileInterface;
use SplFileInfo;

/**
 * A file to upload under an explicit name, for contents that carry no name of their own (a string, a temporary stream),
 * or an uploaded file, which is sent under the name the user gave it.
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
     * The name may be left out for an uploaded file (PSR-7, Symfony, Laravel), which then keeps the name the user
     * gave it, and for any other SplFileInfo, which keeps its own name.
     *
     * @param  string|resource|StreamInterface|UploadedFileInterface|SplFileInfo  $contents
     */
    public static function from(mixed $contents, ?string $filename = null): self
    {
        if ($contents instanceof UploadedFileInterface) {
            $filename ??= $contents->getClientFilename();
            $contents = $contents->getStream();
        } elseif ($contents instanceof SplFileInfo) {
            $filename ??= self::nameOf($contents);
            $path = $contents->getPathname();
            $contents = is_file($path) ? fopen($path, 'r') : false;

            if ($contents === false) {
                throw new InvalidArgumentException("The file [{$path}] could not be opened.");
            }
        }

        if ($filename === null || $filename === '') {
            throw new InvalidArgumentException('A file name is required for contents that have no name of their own.');
        }

        return new self($contents, $filename);
    }

    /**
     * The name the user gave an uploaded file (Symfony, Laravel), or else the name of the file itself.
     */
    private static function nameOf(SplFileInfo $file): string
    {
        if (method_exists($file, 'getClientOriginalName')) {
            $name = $file->getClientOriginalName();

            if (is_string($name) && $name !== '') {
                return $name;
            }
        }

        return $file->getFilename();
    }
}
