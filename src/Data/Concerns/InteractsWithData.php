<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Concerns;

use BackedEnum;
use DateTimeInterface;
use InvalidArgumentException;
use Softgeng\UploadPost\Data\CommonUploadData;
use Softgeng\UploadPost\Data\PlatformOptions;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Support\Iso8601;
use Softgeng\UploadPost\Support\Media;

trait InteractsWithData
{
    /**
     * @param  array<string,mixed>  $data
     */
    protected static function checkFields(array $data): void
    {
        foreach (array_keys($data) as $field) {
            if (! property_exists(static::class, (string) $field)) {
                throw new InvalidArgumentException("Unknown field {$field} in ".static::class.'.');
            }
        }
    }

    protected static function requestString(mixed $value, string $field): ?string
    {
        if ($value !== null && ! is_string($value)) {
            throw new InvalidArgumentException("{$field} must be a string.");
        }

        return $value;
    }

    protected static function requestInt(mixed $value, string $field): ?int
    {
        if ($value === null || is_int($value)) {
            return $value;
        }

        if (is_string($value) && ($number = filter_var($value, FILTER_VALIDATE_INT)) !== false) {
            return $number;
        }

        throw new InvalidArgumentException("{$field} must be an integer.");
    }

    protected static function requestBool(mixed $value, string $field): ?bool
    {
        if ($value === null) {
            return null;
        }

        if (is_bool($value) || is_int($value) || (is_string($value) && trim($value) !== '')) {
            return filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
                ?? throw new InvalidArgumentException("{$field} must be a boolean.");
        }

        throw new InvalidArgumentException("{$field} must be a boolean.");
    }

    /**
     * @template T of BackedEnum
     *
     * @param  class-string<T>  $enum
     * @return T|null
     */
    protected static function requestEnum(mixed $value, string $field, string $enum): ?BackedEnum
    {
        if ($value === null || $value instanceof $enum) {
            return $value;
        }

        return (is_string($value) ? $enum::tryFrom($value) : null)
            ?? throw new InvalidArgumentException("Invalid {$field}.");
    }

    protected static function enumValue(mixed $value): mixed
    {
        return $value instanceof BackedEnum ? $value->value : $value;
    }

    /**
     * @param  list<Platform>  $platforms
     * @return list<string>
     */
    protected static function platformsToValues(array $platforms): array
    {
        return array_map(static fn (Platform $platform): string => $platform->value, $platforms);
    }

    /**
     * PHP cannot type list items, so constructors check them.
     *
     * @param  array<array-key, mixed>  $platforms
     */
    protected static function requirePlatforms(array $platforms, string $field): void
    {
        if (! array_is_list($platforms)) {
            throw new InvalidArgumentException("{$field} must be a list.");
        }

        foreach ($platforms as $platform) {
            if (! $platform instanceof Platform) {
                throw new InvalidArgumentException("{$field} must contain Platform values.");
            }
        }
    }

    protected static function date(DateTimeInterface|string|null $date): ?string
    {
        if (is_string($date) && trim($date) === '') {
            return null;
        }

        return $date instanceof DateTimeInterface ? $date->format(DateTimeInterface::ATOM) : $date;
    }

    protected static function validateScheduledDate(DateTimeInterface|string|null $date): void
    {
        if (is_string($date) && trim($date) !== '' && ! Iso8601::isDate($date)) {
            throw new InvalidArgumentException('scheduled_date must be a valid ISO 8601 date.');
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected static function withoutBlankValues(array $data): array
    {
        return array_filter(
            $data,
            static fn (mixed $value): bool => ! in_array($value, [null, '', []], true)
        );
    }

    /**
     * @return list<mixed>
     */
    protected static function listFrom(mixed $value): array
    {
        if ($value === null || $value === '') {
            return [];
        }

        return is_array($value) ? array_values($value) : [$value];
    }

    /**
     * @return list<Platform>
     */
    protected static function platformListFrom(mixed $value, string $field): array
    {
        if (is_array($value) && ! array_is_list($value)) {
            throw new InvalidArgumentException("{$field} must be a list.");
        }

        return array_map(static fn (mixed $platform): Platform => self::platformFrom($platform, $field), self::listFrom($value));
    }

    protected static function platformFrom(mixed $value, string $field): Platform
    {
        return $value instanceof Platform ? $value
            : (is_string($value) ? Platform::tryFrom($value) : null)
            ?? throw new InvalidArgumentException("Unsupported {$field}: ".(is_string($value) ? $value : get_debug_type($value)).'.');
    }

    /**
     * @return list<string>
     */
    protected static function stringListFrom(mixed $value, string $field): array
    {
        $items = [];

        foreach (self::listFrom($value) as $item) {
            if (! is_string($item)) {
                throw new InvalidArgumentException("{$field} must contain strings.");
            }
            $items[] = $item;
        }

        return $items;
    }

    /**
     * @return list<string|object>
     */
    protected static function mediaListFrom(mixed $value): array
    {
        $media = [];

        foreach (self::listFrom($value) as $item) {
            if (is_string($item) || is_object($item)) {
                $media[] = $item;
            } else {
                throw new InvalidArgumentException('photos must contain media inputs.');
            }
        }

        return $media;
    }

    protected static function intStringOrNull(mixed $value, string $field): int|string|null
    {
        return is_int($value) ? $value : self::requestString($value, $field);
    }

    protected static function dateFrom(mixed $value): DateTimeInterface|string|null
    {
        if ($value instanceof DateTimeInterface || is_string($value) || $value === null) {
            return $value;
        }

        throw new InvalidArgumentException('scheduled_date must be a string or DateTimeInterface.');
    }

    protected static function mediaInputFrom(mixed $value): string|object
    {
        return is_string($value) || is_object($value) ? $value : '';
    }

    protected static function mediaInputOrNull(mixed $value, string $field): string|object|null
    {
        if ($value !== null && ! is_string($value) && ! is_object($value)) {
            throw new InvalidArgumentException("Invalid {$field} media input.");
        }

        return $value;
    }

    protected static function mediaIsUrl(mixed $value): bool
    {
        return (is_string($value) && preg_match('/^https?:\/\//i', $value) === 1)
            || ($value instanceof Media && $value->isUrl());
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected static function commonFrom(array $data): CommonUploadData
    {
        $common = $data['common'] ?? null;

        if ($common instanceof CommonUploadData) {
            return $common;
        }

        if ($common !== null && ! is_array($common)) {
            throw new InvalidArgumentException('common must be an array or CommonUploadData.');
        }

        return CommonUploadData::fromArray($common ?? array_diff_key($data, get_class_vars(self::class)));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected static function optionsFrom(array $data): PlatformOptions
    {
        if (isset($data['common'])) {
            self::checkFields($data);
        }
        $options = $data['options'] ?? [];

        if ($options instanceof PlatformOptions) {
            return $options;
        }

        if (! is_array($options)) {
            throw new InvalidArgumentException('options must be an array or PlatformOptions.');
        }

        return PlatformOptions::fromArray($options);
    }

    /**
     * @return list<string>|string|null
     */
    protected static function stringListOrStringOrNull(mixed $value, string $field): array|string|null
    {
        return is_array($value) ? self::stringListFrom($value, $field) : self::requestString($value, $field);
    }

    /**
     * @param  list<string>  $allowed
     */
    protected function validateMediaType(mixed $value, array $allowed, string $upload): void
    {
        $value = self::enumValue($value);
        if ($value !== null && ! in_array($value, $allowed, true)) {
            throw new InvalidArgumentException("Invalid media type for {$upload} uploads.");
        }
    }

    protected function hasText(?string $value): bool
    {
        return $value !== null && trim($value) !== '';
    }
}
