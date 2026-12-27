<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Support;

use BackedEnum;
use InvalidArgumentException;

final class MultipartPayload
{
    /** @var list<array{name:string,contents:mixed,filename?:string}> */
    private array $parts = [];

    public function field(string $name, mixed $value, bool $allowEmpty = false): self
    {
        // Blank optional values are unset; whitespace-only strings count as blank.
        if ($value === null || (is_string($value) && trim($value) === '' && ! $allowEmpty)) {
            return $this;
        }
        if (is_bool($value)) {
            $value = $value ? 'true' : 'false';
        }
        if ($value instanceof BackedEnum) {
            $value = $value->value;
        }
        if (is_array($value)) {
            foreach ($value as $item) {
                if (is_array($item)) {
                    throw new InvalidArgumentException("{$name} cannot contain nested arrays.");
                }
                $this->field($name, $item);
            }

            return $this;
        }
        $this->parts[] = ['name' => $name, 'contents' => (string) $value];

        return $this;
    }

    /** @param array<array-key, mixed>|string|null $value */
    public function json(string $name, array|string|null $value): self
    {
        if ($value === []) {
            return $this;
        }

        return $this->field($name, is_array($value) ? json_encode($value, JSON_THROW_ON_ERROR) : $value);
    }

    public function media(string $name, string|object|null $media): self
    {
        if ($media === null || (is_string($media) && trim($media) === '')) {
            return $this;
        }
        $this->parts[] = ($media instanceof Media ? $media : Media::from($media))->toMultipartPart($name);

        return $this;
    }

    /** @return list<array{name:string,contents:mixed,filename?:string}> */
    public function all(): array
    {
        return $this->parts;
    }
}
