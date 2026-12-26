<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\Analytics\AudienceData;
use Softgeng\UploadPost\Data\Analytics\BenchmarkData;
use Softgeng\UploadPost\Data\Analytics\DailyFollowersData;
use Softgeng\UploadPost\Data\Analytics\DateRangeData;
use Softgeng\UploadPost\Data\Analytics\HourlyActivityData;
use Softgeng\UploadPost\Data\Analytics\ProfileActionsData;
use Softgeng\UploadPost\Enums\BenchmarkCategory;

final readonly class AudienceResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<HourlyActivityData>  $activity_by_hour
     * @param  list<DailyFollowersData>  $followers_daily
     * @param  list<BenchmarkCategory>  $benchmark_categories
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $platform = null,
        public ?DateRangeData $range = null,
        public ?AudienceData $audience = null,
        public array $activity_by_hour = [],
        public array $followers_daily = [],
        public ?ProfileActionsData $profile_actions = null,
        public ?string $bio_description = null,
        public array $benchmark_categories = [],
        public ?BenchmarkData $benchmark = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $categories = array_map(BenchmarkCategory::tryFrom(...), self::stringsOf($raw['benchmark_categories'] ?? null));

        return new self(
            $raw,
            self::boolOrNull($raw['success'] ?? null),
            self::stringOrNull($raw['platform'] ?? null),
            is_array($raw['range'] ?? null) ? DateRangeData::fromArray($raw['range']) : null,
            is_array($raw['audience'] ?? null) ? AudienceData::fromArray($raw['audience']) : null,
            self::listOf($raw['activity_by_hour'] ?? null, static fn (array $item): HourlyActivityData => HourlyActivityData::fromArray($item)),
            self::listOf($raw['followers_daily'] ?? null, static fn (array $item): DailyFollowersData => DailyFollowersData::fromArray($item)),
            is_array($raw['profile_actions'] ?? null) ? ProfileActionsData::fromArray($raw['profile_actions']) : null,
            self::stringOrNull($raw['bio_description'] ?? null),
            array_values(array_filter($categories)),
            is_array($raw['benchmark'] ?? null) ? BenchmarkData::fromArray($raw['benchmark']) : null,
        );
    }
}
