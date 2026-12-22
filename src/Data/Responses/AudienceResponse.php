<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\Analytics\AudienceData;
use Softgeng\UploadPost\Data\Analytics\BenchmarkData;
use Softgeng\UploadPost\Data\Analytics\DailyFollowersData;
use Softgeng\UploadPost\Data\Analytics\DateRangeData;
use Softgeng\UploadPost\Data\Analytics\HourlyActivityData;
use Softgeng\UploadPost\Support\Arr;

final readonly class AudienceResponse extends ApiResponse
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $platform = null,
        public ?DateRangeData $range = null,
        public ?AudienceData $audience = null,
        /** @var list<HourlyActivityData> */
        public array $activity_by_hour = [],
        /** @var list<DailyFollowersData> */
        public array $followers_daily = [],
        /** @var array<string, mixed> */
        public array $profile_actions = [],
        public ?string $bio_description = null,
        /** @var list<string> */
        public array $benchmark_categories = [],
        public ?BenchmarkData $benchmark = null,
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
            is_array($raw['range'] ?? null) ? DateRangeData::fromArray($raw['range']) : null,
            is_array($raw['audience'] ?? null) ? AudienceData::fromArray($raw['audience']) : null,
            array_map(HourlyActivityData::fromArray(...), self::listOfArrays($raw['activity_by_hour'] ?? null)),
            array_map(DailyFollowersData::fromArray(...), self::listOfArrays($raw['followers_daily'] ?? null)),
            self::stringKeyedArray(Arr::get($raw, 'profile_actions')),
            self::stringOrNull(Arr::get($raw, 'bio_description')),
            array_values(array_filter(self::arrayOrEmpty(Arr::get($raw, 'benchmark_categories')), is_string(...))),
            is_array($raw['benchmark'] ?? null) ? BenchmarkData::fromArray($raw['benchmark']) : null,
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
