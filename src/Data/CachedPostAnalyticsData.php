<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Data\Analytics\PostMetricsData;

/** One post's metrics as last read live. `captured_at` tells how fresh they are. */
final readonly class CachedPostAnalyticsData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?string $post_id = null,
        public ?string $platform = null,
        public ?string $profile_username = null,
        public ?string $date = null,
        public ?string $captured_at = null,
        public ?PostMetricsData $metrics = null,
        public ?string $post_url = null,
        public ?string $media_type = null,
        public ?string $upload_timestamp = null,
        public ?string $original_publish_id = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            post_id: self::stringOrNull($raw['post_id'] ?? null),
            platform: self::stringOrNull($raw['platform'] ?? null),
            profile_username: self::stringOrNull($raw['profile_username'] ?? null),
            date: self::stringOrNull($raw['date'] ?? null),
            captured_at: self::stringOrNull($raw['captured_at'] ?? null),
            metrics: is_array($raw['metrics'] ?? null) ? PostMetricsData::fromArray($raw['metrics']) : null,
            post_url: self::stringOrNull($raw['post_url'] ?? null),
            media_type: self::stringOrNull($raw['media_type'] ?? null),
            upload_timestamp: self::stringOrNull($raw['upload_timestamp'] ?? null),
            original_publish_id: self::stringOrNull($raw['original_publish_id'] ?? null),
        );
    }
}
