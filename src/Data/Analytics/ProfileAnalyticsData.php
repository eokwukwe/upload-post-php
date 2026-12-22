<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;

final readonly class ProfileAnalyticsData extends ResponseData
{
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $message = null,
        public ?string $error = null,
        public ?bool $silent = null,
        public ?bool $needs_reconnect = null,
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
        /** @var list<AnalyticsTimeSeriesPointData>|null */
        public ?array $reach_timeseries = null,
        /** @var list<AnalyticsTimeSeriesPointData>|null */
        public ?array $impressions_timeseries = null,
        public ?DemographicsData $follower_demographics = null,
        public ?DemographicsData $engaged_audience_demographics = null,
        /** @var array<int|string, mixed>|null */
        public ?array $breakdowns_detail = null,
        public ?string $metric_type = null,
        public ?string $primary_impressions_field = null,
        /** @var list<string>|null */
        public ?array $available_metrics = null,
        /** @var array<string, string>|null */
        public ?array $metric_labels = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $metrics = $raw['available_metrics'] ?? null;
        $labels = $raw['metric_labels'] ?? null;

        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            message: self::stringOrNull($raw['message'] ?? null),
            error: self::stringOrNull($raw['error'] ?? null),
            silent: self::boolOrNull($raw['silent'] ?? null),
            needs_reconnect: self::boolOrNull($raw['needs_reconnect'] ?? null),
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
            reach_timeseries: self::series($raw['reach_timeseries'] ?? null),
            impressions_timeseries: self::series($raw['impressions_timeseries'] ?? null),
            follower_demographics: is_array($raw['follower_demographics'] ?? null) ? DemographicsData::fromArray($raw['follower_demographics']) : null,
            engaged_audience_demographics: is_array($raw['engaged_audience_demographics'] ?? null) ? DemographicsData::fromArray($raw['engaged_audience_demographics']) : null,
            breakdowns_detail: is_array($raw['breakdowns_detail'] ?? null) ? $raw['breakdowns_detail'] : null,
            metric_type: self::stringOrNull($raw['metric_type'] ?? null),
            primary_impressions_field: self::stringOrNull($raw['primary_impressions_field'] ?? null),
            available_metrics: is_array($metrics) ? array_values(array_filter($metrics, is_string(...))) : null,
            metric_labels: is_array($labels) ? array_filter($labels, static fn ($label, $key): bool => is_string($key) && is_string($label), ARRAY_FILTER_USE_BOTH) : null,
        );
    }

    /** @return list<AnalyticsTimeSeriesPointData>|null */
    private static function series(mixed $points): ?array
    {
        return is_array($points) ? array_map(AnalyticsTimeSeriesPointData::fromArray(...), array_values(array_filter($points, is_array(...)))) : null;
    }
}
