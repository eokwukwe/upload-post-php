<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Data\Analytics\PostMetricsData;
use Softgeng\UploadPost\Data\Analytics\ProfileMetricsData;
use Softgeng\UploadPost\Enums\LiveLimitReason;

final readonly class PostAnalyticsPlatformData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<string>  $available_metrics
     * @param  array<string, string>  $metric_labels
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $platform_post_id = null,
        public ?string $post_url = null,
        public ?string $original_publish_id = null,
        public ?string $error_message = null,
        public ?int $media_size_bytes = null,
        public ?string $target_linkedin_page_id = null,
        public ?PostMetricsData $post_metrics = null,
        public ?string $post_metrics_source = null,
        public ?string $post_metrics_error = null,
        public ?ProfileMetricsData $profile_snapshot_at_post_date = null,
        public ?ProfileMetricsData $profile_snapshot_latest = null,
        public ?string $profile_snapshot_latest_date = null,
        public array $available_metrics = [],
        public array $metric_labels = [],
        public ?string $primary_impressions_field = null,
        public ?string $served_from = null,
        public ?bool $from_snapshot = null,
        public ?string $as_of = null,
        public ?string $next_refresh_at = null,
        public ?string $notice = null,
        public ?LiveLimitReason $live_limit_reason = null,
        public ?bool $quota_exceeded = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $metrics = $raw['post_metrics'] ?? null;
        $atPostDate = $raw['profile_snapshot_at_post_date'] ?? null;
        $latest = $raw['profile_snapshot_latest'] ?? null;

        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            platform_post_id: self::stringOrNull($raw['platform_post_id'] ?? null),
            post_url: self::stringOrNull($raw['post_url'] ?? null),
            original_publish_id: self::stringOrNull($raw['original_publish_id'] ?? null),
            error_message: self::stringOrNull($raw['error_message'] ?? null),
            media_size_bytes: self::intOrNull($raw['media_size_bytes'] ?? null),
            target_linkedin_page_id: self::stringOrNull($raw['target_linkedin_page_id'] ?? null),
            post_metrics: is_array($metrics) ? PostMetricsData::fromArray($metrics) : null,
            post_metrics_source: self::stringOrNull($raw['post_metrics_source'] ?? null),
            post_metrics_error: self::stringOrNull($raw['post_metrics_error'] ?? null),
            profile_snapshot_at_post_date: is_array($atPostDate) ? ProfileMetricsData::fromArray($atPostDate) : null,
            profile_snapshot_latest: is_array($latest) ? ProfileMetricsData::fromArray($latest) : null,
            profile_snapshot_latest_date: self::stringOrNull($raw['profile_snapshot_latest_date'] ?? null),
            available_metrics: self::stringsOf($raw['available_metrics'] ?? null),
            metric_labels: self::stringMap($raw['metric_labels'] ?? null),
            primary_impressions_field: self::stringOrNull($raw['primary_impressions_field'] ?? null),
            served_from: self::stringOrNull($raw['served_from'] ?? null),
            from_snapshot: self::boolOrNull($raw['from_snapshot'] ?? null),
            as_of: self::stringOrNull($raw['as_of'] ?? null),
            next_refresh_at: self::stringOrNull($raw['next_refresh_at'] ?? null),
            notice: self::stringOrNull($raw['notice'] ?? null),
            live_limit_reason: LiveLimitReason::tryFrom(self::stringOrNull($raw['live_limit_reason'] ?? null) ?? ''),
            quota_exceeded: self::boolOrNull($raw['quota_exceeded'] ?? null),
        );
    }
}
