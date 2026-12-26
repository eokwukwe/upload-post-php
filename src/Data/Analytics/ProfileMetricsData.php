<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;

/** The profile-level metrics stored in daily snapshots. Absent metrics are null. */
final readonly class ProfileMetricsData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?int $followers = null,
        public ?int $reach = null,
        public ?int $views = null,
        public ?int $impressions = null,
        public ?int $likes = null,
        public ?int $comments = null,
        public ?int $shares = null,
        public ?int $saves = null,
        public ?int $profileViews = null,
        public ?int $video_count = null,
        public ?int $following = null,
        public ?int $pin_clicks = null,
        public ?int $outbound_clicks = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            followers: self::intOrNull($raw['followers'] ?? null),
            reach: self::intOrNull($raw['reach'] ?? null),
            views: self::intOrNull($raw['views'] ?? null),
            impressions: self::intOrNull($raw['impressions'] ?? null),
            likes: self::intOrNull($raw['likes'] ?? null),
            comments: self::intOrNull($raw['comments'] ?? null),
            shares: self::intOrNull($raw['shares'] ?? null),
            saves: self::intOrNull($raw['saves'] ?? null),
            profileViews: self::intOrNull($raw['profileViews'] ?? null),
            video_count: self::intOrNull($raw['video_count'] ?? null),
            following: self::intOrNull($raw['following'] ?? null),
            pin_clicks: self::intOrNull($raw['pin_clicks'] ?? null),
            outbound_clicks: self::intOrNull($raw['outbound_clicks'] ?? null),
        );
    }
}
