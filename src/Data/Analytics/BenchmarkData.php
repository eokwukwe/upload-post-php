<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;

final readonly class BenchmarkData extends ResponseData
{
    public function __construct(
        array $raw,
        public ?string $category = null,
        public ?float $average_comments = null,
        public ?float $average_engagement_rate = null,
        public ?float $average_follower_count = null,
        public ?float $average_follower_growth = null,
        public ?float $average_likes = null,
        public ?float $average_shares = null,
        public ?float $average_video_count = null,
        public ?float $average_video_views = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::stringOrNull($raw['category'] ?? null),
            self::floatOrNull($raw['average_comments'] ?? null),
            self::floatOrNull($raw['average_engagement_rate'] ?? null),
            self::floatOrNull($raw['average_follower_count'] ?? null),
            self::floatOrNull($raw['average_follower_growth'] ?? null),
            self::floatOrNull($raw['average_likes'] ?? null),
            self::floatOrNull($raw['average_shares'] ?? null),
            self::floatOrNull($raw['average_video_count'] ?? null),
            self::floatOrNull($raw['average_video_views'] ?? null),
        );
    }
}
