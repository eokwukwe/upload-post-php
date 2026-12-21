<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Support\Arr;

final readonly class AudienceResponse extends ApiResponse
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $platform = null,
        /** @var array<string, mixed> */
        public array $range = [],
        /** @var array<string, mixed> */
        public array $audience = [],
        /** @var list<array<string, mixed>> */
        public array $activity_by_hour = [],
        /** @var list<array<string, mixed>> */
        public array $followers_daily = [],
        /** @var array<string, mixed> */
        public array $profile_actions = [],
        public ?string $bio_description = null,
        /** @var list<string> */
        public array $benchmark_categories = [],
        /** @var array<string, mixed>|null */
        public ?array $benchmark = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::boolOrNull(Arr::get($raw, 'success')),
            self::stringOrNull(Arr::get($raw, 'platform')),
            self::stringKeyedArray(Arr::get($raw, 'range')),
            self::stringKeyedArray(Arr::get($raw, 'audience')),
            self::listOfArrays(Arr::get($raw, 'activity_by_hour')),
            self::listOfArrays(Arr::get($raw, 'followers_daily')),
            self::stringKeyedArray(Arr::get($raw, 'profile_actions')),
            self::stringOrNull(Arr::get($raw, 'bio_description')),
            array_values(array_filter(self::arrayOrEmpty(Arr::get($raw, 'benchmark_categories')), is_string(...))),
            is_array(Arr::get($raw, 'benchmark')) ? Arr::get($raw, 'benchmark') : null,
        );
    }

    /** @return array<string, mixed> */
    private static function stringKeyedArray(mixed $value): array
    {
        $fields = [];
        foreach (self::arrayOrEmpty($value) as $key => $item) {
            if (is_string($key)) {
                $fields[$key] = $item;
            }
        }

        return $fields;
    }

    /** @return list<array<string, mixed>> */
    private static function listOfArrays(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        return array_values(array_filter($value, is_array(...)));
    }
}
