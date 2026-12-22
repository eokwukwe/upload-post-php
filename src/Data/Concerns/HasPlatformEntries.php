<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Concerns;

use Softgeng\UploadPost\Enums\Platform;
use Traversable;

trait HasPlatformEntries
{
    /** @param array<array-key, mixed> $values */
    public static function fromArray(array $values): self
    {
        $entries = [];
        foreach (Platform::cases() as $platform) {
            $key = $platform->value;
            $value = $values[$key] ?? null;
            if (is_array($value)) {
                $entries[$key] = self::ENTRY::fromArray($value);
            }
        }

        return new self(...$entries);
    }

    public function getIterator(): Traversable
    {
        yield from array_filter(get_object_vars($this));
    }
}
