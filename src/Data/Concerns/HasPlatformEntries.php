<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Concerns;

use Softgeng\UploadPost\Enums\Platform;
use Traversable;

/**
 * Adds one nullable property per Platform, read from the matching key of an API body.
 * A using class defines ENTRY, the entry DTO class with a static fromArray().
 */
trait HasPlatformEntries
{
    /** @param array<array-key, mixed> $values */
    public static function fromArray(array $values): self
    {
        return new self(...self::platformEntries($values));
    }

    public function getIterator(): Traversable
    {
        foreach (Platform::cases() as $platform) {
            $entry = $this->{$platform->value};
            if ($entry !== null) {
                yield $platform->value => $entry;
            }
        }
    }

    /**
     * @param  array<array-key, mixed>  $values
     * @return array<string, mixed>
     */
    protected static function platformEntries(array $values): array
    {
        $entries = [];
        foreach (Platform::cases() as $platform) {
            $value = $values[$platform->value] ?? null;
            if (is_array($value)) {
                $entries[$platform->value] = self::ENTRY::fromArray($value);
            }
        }

        return $entries;
    }
}
