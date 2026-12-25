<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Support\Arr;

abstract readonly class ResponseData
{
    /**
     * @param  array<int|string, mixed>  $raw
     */
    public function __construct(public array $raw) {}

    public function get(string $key, mixed $default = null): mixed
    {
        return Arr::get($this->raw, $key, $default);
    }

    /**
     * @return array<int|string, mixed>
     */
    public function toArray(): array
    {
        return $this->raw;
    }

    protected static function stringOrNull(mixed $value): ?string
    {
        if ($value === null || $value === '' || ! is_scalar($value)) {
            return null;
        }

        return (string) $value;
    }

    protected static function boolOrNull(mixed $value): ?bool
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_bool($value)) {
            return $value;
        }

        return filter_var($value, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
    }

    protected static function intOrNull(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return is_numeric($value) ? (int) $value : null;
    }

    protected static function floatOrNull(mixed $value): ?float
    {
        return is_numeric($value) ? (float) $value : null;
    }

    /** @return string|array<int|string, mixed>|null */
    protected static function platformPostId(mixed $value): string|array|null
    {
        return is_array($value) ? $value : self::stringOrNull($value);
    }

    /**
     * Maps each object entry of a list and skips entries that are not objects.
     *
     * @template T
     *
     * @param  callable(array<string, mixed>): T  $mapper
     * @return list<T>
     */
    protected static function listOf(mixed $value, callable $mapper): array
    {
        if (! is_array($value)) {
            return [];
        }

        return array_values(array_map($mapper, array_filter($value, is_array(...))));
    }

    /**
     * @return list<string>
     */
    protected static function stringsOf(mixed $value): array
    {
        return is_array($value) ? array_values(array_filter($value, is_string(...))) : [];
    }

    /**
     * @return array<int|string, mixed>
     */
    protected static function arrayOrEmpty(mixed $value): array
    {
        return is_array($value) ? $value : [];
    }
}
