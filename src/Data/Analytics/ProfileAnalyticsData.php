<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;
use Softgeng\UploadPost\Enums\LiveLimitReason;
use Softgeng\UploadPost\Enums\MetricType;

final readonly class ProfileAnalyticsData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<AnalyticsTimeSeriesPointData>  $reach_timeseries
     * @param  list<AnalyticsTimeSeriesPointData>  $impressions_timeseries
     * @param  array<array-key, mixed>  $breakdowns_detail  Instagram `{ metric: { breakdown: { value: count } } }`
     * @param  list<string>  $available_metrics
     * @param  array<string, string>  $metric_labels
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $message = null,
        public ?string $error = null,
        public ?bool $silent = null,
        public ?bool $needs_reconnect = null,
        public ?bool $from_snapshot = null,
        public ?string $as_of = null,
        public ?string $notice = null,
        public ?LiveLimitReason $live_limit_reason = null,
        public ?int $followers = null,
        public ?int $reach = null,
        public ?int $views = null,
        public ?int $impressions = null,
        public ?int $profileViews = null,
        public ?int $likes = null,
        public ?int $comments = null,
        public ?int $shares = null,
        public ?int $saves = null,
        public ?float $watch_time_minutes = null,
        public ?float $average_view_duration_seconds = null,
        public ?int $period_days = null,
        public array $reach_timeseries = [],
        public array $impressions_timeseries = [],
        public ?DemographicsData $follower_demographics = null,
        public ?DemographicsData $engaged_audience_demographics = null,
        public array $breakdowns_detail = [],
        public ?MetricType $metric_type = null,
        public ?string $primary_impressions_field = null,
        public array $available_metrics = [],
        public array $metric_labels = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $point = static fn (array $item): AnalyticsTimeSeriesPointData => AnalyticsTimeSeriesPointData::fromArray($item);

        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            message: self::stringOrNull($raw['message'] ?? null),
            error: self::stringOrNull($raw['error'] ?? null),
            silent: self::boolOrNull($raw['silent'] ?? null),
            needs_reconnect: self::boolOrNull($raw['needs_reconnect'] ?? null),
            from_snapshot: self::boolOrNull($raw['from_snapshot'] ?? null),
            as_of: self::stringOrNull($raw['as_of'] ?? null),
            notice: self::stringOrNull($raw['notice'] ?? null),
            live_limit_reason: LiveLimitReason::tryFrom(self::stringOrNull($raw['live_limit_reason'] ?? null) ?? ''),
            followers: self::intOrNull($raw['followers'] ?? null),
            reach: self::intOrNull($raw['reach'] ?? null),
            views: self::intOrNull($raw['views'] ?? null),
            impressions: self::intOrNull($raw['impressions'] ?? null),
            profileViews: self::intOrNull($raw['profileViews'] ?? null),
            likes: self::intOrNull($raw['likes'] ?? null),
            comments: self::intOrNull($raw['comments'] ?? null),
            shares: self::intOrNull($raw['shares'] ?? null),
            saves: self::intOrNull($raw['saves'] ?? null),
            watch_time_minutes: self::floatOrNull($raw['watch_time_minutes'] ?? null),
            average_view_duration_seconds: self::floatOrNull($raw['average_view_duration_seconds'] ?? null),
            period_days: self::intOrNull($raw['period_days'] ?? null),
            reach_timeseries: self::listOf($raw['reach_timeseries'] ?? null, $point),
            impressions_timeseries: self::listOf($raw['impressions_timeseries'] ?? null, $point),
            follower_demographics: is_array($raw['follower_demographics'] ?? null) ? DemographicsData::fromArray($raw['follower_demographics']) : null,
            engaged_audience_demographics: is_array($raw['engaged_audience_demographics'] ?? null) ? DemographicsData::fromArray($raw['engaged_audience_demographics']) : null,
            breakdowns_detail: self::arrayOrEmpty($raw['breakdowns_detail'] ?? null),
            metric_type: MetricType::tryFrom(self::stringOrNull($raw['metric_type'] ?? null) ?? ''),
            primary_impressions_field: self::stringOrNull($raw['primary_impressions_field'] ?? null),
            available_metrics: self::stringsOf($raw['available_metrics'] ?? null),
            metric_labels: self::stringMap($raw['metric_labels'] ?? null),
        );
    }
}
