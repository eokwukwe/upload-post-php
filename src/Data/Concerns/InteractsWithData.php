<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Concerns;

use BackedEnum;
use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use Exception;
use InvalidArgumentException;
use Softgeng\UploadPost\Data\CommonUploadData;
use Softgeng\UploadPost\Data\PlatformOptions;
use Softgeng\UploadPost\Enums\Platform;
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
     * @param  list<Platform|string>  $platforms
     * @return list<string>
     */
    protected static function platformsToValues(array $platforms): array
    {
        return array_map(
            static fn (Platform|string $p): string => trim($p instanceof Platform ? $p->value : $p),
            $platforms,
        );
    }

    protected static function date(DateTimeInterface|string|null $date): ?string
    {
        if (is_string($date) && trim($date) === '') {
            return null;
        }

        return $date instanceof DateTimeInterface ? $date->format(DateTimeInterface::ATOM) : $date;
    }

    protected static function validateScheduledDate(
        DateTimeInterface|string|null $date,
        ?string $timezone = null,
        bool $enforceMaximumHorizon = true,
    ): void {
        if ($date === null || (is_string($date) && trim($date) === '')) {
            return;
        }

        try {
            if ($date instanceof DateTimeInterface) {
                $scheduled = DateTimeImmutable::createFromInterface($date);
            } else {
                if (! self::isIso8601Date($date)) {
                    throw new InvalidArgumentException('scheduled_date must be a valid ISO 8601 date.');
                }

                $zone = $timezone !== null && trim($timezone) !== ''
                    ? new DateTimeZone($timezone)
                    : new DateTimeZone('UTC');
                $scheduled = new DateTimeImmutable($date, $zone);
            }
        } catch (Exception $e) {
            throw new InvalidArgumentException('scheduled_date must be a valid ISO 8601 date.', $e->getCode(), previous: $e);
        }

        $now = new DateTimeImmutable('now');

        if ($scheduled <= $now) {
            throw new InvalidArgumentException('scheduled_date must be in the future.');
        }

        if ($enforceMaximumHorizon && $scheduled > $now->modify('+365 days')) {
            throw new InvalidArgumentException('scheduled_date cannot be more than 365 days in the future.');
        }
    }

    protected static function isIso8601Date(string $value): bool
    {
        return preg_match('/^\d{4}-\d{2}-\d{2}(?:[Tt ]\d{2}:\d{2}(?::\d{2}(?:\.\d+)?)?(?:[Zz]|[+-]\d{2}:?\d{2})?)?$/D', trim($value)) === 1;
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
     * @return list<Platform|string>
     */
    protected static function platformListFrom(mixed $value): array
    {
        $platforms = [];

        foreach (self::listFrom($value) as $platform) {
            if ($platform instanceof Platform || is_string($platform)) {
                $platforms[] = $platform;
            } elseif (is_scalar($platform)) {
                $platforms[] = (string) $platform;
            } else {
                throw new InvalidArgumentException('platforms must contain platform names or Platform values.');
            }
        }

        return $platforms;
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
