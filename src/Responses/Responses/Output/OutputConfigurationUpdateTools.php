<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Output;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-import-type OutputConfigurationUpdateToolEntryType from OutputConfigurationUpdateToolEntry
 * @phpstan-import-type OutputConfigurationUpdateToolReferenceType from OutputConfigurationUpdateToolReference
 *
 * @phpstan-type OutputConfigurationUpdateToolsType array{add?: list<OutputConfigurationUpdateToolEntryType>|null, remove?: list<OutputConfigurationUpdateToolReferenceType>|null, replace?: list<OutputConfigurationUpdateToolEntryType>}
 *
 * @implements ResponseContract<OutputConfigurationUpdateToolsType>
 */
final class OutputConfigurationUpdateTools implements ResponseContract
{
    /**
     * @use ArrayAccessible<OutputConfigurationUpdateToolsType>
     */
    use ArrayAccessible;

    /**
     * @param  list<OutputConfigurationUpdateToolEntry>|null  $add
     * @param  list<OutputConfigurationUpdateToolReference>|null  $remove
     * @param  list<OutputConfigurationUpdateToolEntry>|null  $replace
     */
    private function __construct(
        public readonly ?array $add,
        public readonly ?array $remove,
        public readonly ?array $replace,
    ) {}

    /**
     * @param  OutputConfigurationUpdateToolsType  $attributes
     */
    public static function from(array $attributes): self
    {
        // PHPStan 2.4.0 widens the element types when narrowing this array shape.
        /** @var list<OutputConfigurationUpdateToolEntryType>|null $add */
        $add = $attributes['add'] ?? null;
        /** @var list<OutputConfigurationUpdateToolReferenceType>|null $remove */
        $remove = $attributes['remove'] ?? null;
        /** @var list<OutputConfigurationUpdateToolEntryType>|null $replace */
        $replace = $attributes['replace'] ?? null;

        return new self(
            add: $add === null ? null : array_map(OutputConfigurationUpdateToolEntry::from(...), $add),
            remove: $remove === null ? null : array_map(OutputConfigurationUpdateToolReference::from(...), $remove),
            replace: $replace === null ? null : array_map(OutputConfigurationUpdateToolEntry::from(...), $replace),
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->add !== null) {
            $data['add'] = array_map(static fn (OutputConfigurationUpdateToolEntry $entry): array => $entry->toArray(), $this->add);
        }

        if ($this->remove !== null) {
            $data['remove'] = array_map(static fn (OutputConfigurationUpdateToolReference $reference): array => $reference->toArray(), $this->remove);
        }

        if ($this->replace !== null) {
            $data['replace'] = array_map(static fn (OutputConfigurationUpdateToolEntry $entry): array => $entry->toArray(), $this->replace);
        }

        return $data;
    }
}
