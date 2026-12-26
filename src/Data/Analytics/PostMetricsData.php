<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;

/**
 * Live metrics of one post. Each platform returns its own subset, and a metric the platform
 * did not report is null or an empty list, never zero.
 */
final readonly class PostMetricsData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  array<array-key, int>  $profile_activity_breakdown
     * @param  list<RetentionPointData>  $retention
     * @param  list<ImpressionSourceData>  $impression_sources
     * @param  list<AudienceTypeData>  $audience_types
     * @param  array<array-key, mixed>  $audience  TikTok `countries`, `cities` and `genders` of the post's viewers
     * @param  list<RetentionPointData>  $engagement_likes
     */
    public function __construct(
        array $raw,
        public ?int $views = null,
        public ?int $likes = null,
        public ?int $comments = null,
        public ?int $shares = null,
        public ?int $reach = null,
        public ?int $impressions = null,
        public ?int $saves = null,
        public ?int $favorites = null,
        public ?int $reactions = null,
        public ?int $replies = null,
        public ?int $reposts = null,
        public ?int $bookmarks = null,
        public ?int $quotes = null,
        public ?float $watch_time_minutes = null,
        public ?float $average_view_duration_seconds = null,
        public ?float $average_view_percentage = null,
        public ?string $media_product_type = null,
        public ?int $shares_count = null,
        public ?int $saved_count = null,
        public ?int $reposts_count = null,
        public ?int $total_like_count = null,
        public ?int $total_comments_count = null,
        public ?int $total_views_count = null,
        public ?int $total_views = null,
        public ?int $link_clicks = null,
        public ?int $crossposted_views = null,
        public ?int $facebook_views = null,
        public ?int $profile_activity = null,
        public array $profile_activity_breakdown = [],
        public ?float $reels_skip_rate = null,
        public ?int $new_followers = null,
        public ?int $profile_views = null,
        public ?float $full_video_watched_rate = null,
        public ?float $average_time_watched = null,
        public ?float $total_time_watched = null,
        public ?bool $is_ai_generated = null,
        public array $retention = [],
        public array $impression_sources = [],
        public array $audience_types = [],
        public array $audience = [],
        public ?string $media_type = null,
        public array $engagement_likes = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $point = static fn (array $item): RetentionPointData => RetentionPointData::fromArray($item);

        return new self(
            $raw,
            views: self::intOrNull($raw['views'] ?? null),
            likes: self::intOrNull($raw['likes'] ?? null),
            comments: self::intOrNull($raw['comments'] ?? null),
            shares: self::intOrNull($raw['shares'] ?? null),
            reach: self::intOrNull($raw['reach'] ?? null),
            impressions: self::intOrNull($raw['impressions'] ?? null),
            saves: self::intOrNull($raw['saves'] ?? null),
            favorites: self::intOrNull($raw['favorites'] ?? null),
            reactions: self::intOrNull($raw['reactions'] ?? null),
            replies: self::intOrNull($raw['replies'] ?? null),
            reposts: self::intOrNull($raw['reposts'] ?? null),
            bookmarks: self::intOrNull($raw['bookmarks'] ?? null),
            quotes: self::intOrNull($raw['quotes'] ?? null),
            watch_time_minutes: self::floatOrNull($raw['watch_time_minutes'] ?? null),
            average_view_duration_seconds: self::floatOrNull($raw['average_view_duration_seconds'] ?? null),
            average_view_percentage: self::floatOrNull($raw['average_view_percentage'] ?? null),
            media_product_type: self::stringOrNull($raw['media_product_type'] ?? null),
            shares_count: self::intOrNull($raw['shares_count'] ?? null),
            saved_count: self::intOrNull($raw['saved_count'] ?? null),
            reposts_count: self::intOrNull($raw['reposts_count'] ?? null),
            total_like_count: self::intOrNull($raw['total_like_count'] ?? null),
            total_comments_count: self::intOrNull($raw['total_comments_count'] ?? null),
            total_views_count: self::intOrNull($raw['total_views_count'] ?? null),
            total_views: self::intOrNull($raw['total_views'] ?? null),
            link_clicks: self::intOrNull($raw['link_clicks'] ?? null),
            crossposted_views: self::intOrNull($raw['crossposted_views'] ?? null),
            facebook_views: self::intOrNull($raw['facebook_views'] ?? null),
            profile_activity: self::intOrNull($raw['profile_activity'] ?? null),
            profile_activity_breakdown: self::intMap($raw['profile_activity_breakdown'] ?? null),
            reels_skip_rate: self::floatOrNull($raw['reels_skip_rate'] ?? null),
            new_followers: self::intOrNull($raw['new_followers'] ?? null),
            profile_views: self::intOrNull($raw['profile_views'] ?? null),
            full_video_watched_rate: self::floatOrNull($raw['full_video_watched_rate'] ?? null),
            average_time_watched: self::floatOrNull($raw['average_time_watched'] ?? null),
            total_time_watched: self::floatOrNull($raw['total_time_watched'] ?? null),
            is_ai_generated: self::boolOrNull($raw['is_ai_generated'] ?? null),
            retention: self::listOf($raw['retention'] ?? null, $point),
            impression_sources: self::listOf($raw['impression_sources'] ?? null, static fn (array $item): ImpressionSourceData => ImpressionSourceData::fromArray($item)),
            audience_types: self::listOf($raw['audience_types'] ?? null, static fn (array $item): AudienceTypeData => AudienceTypeData::fromArray($item)),
            audience: self::arrayOrEmpty($raw['audience'] ?? null),
            media_type: self::stringOrNull($raw['media_type'] ?? null),
            engagement_likes: self::listOf($raw['engagement_likes'] ?? null, $point),
        );
    }
}
