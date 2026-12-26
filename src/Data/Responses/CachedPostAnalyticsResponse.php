<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\CachedPostAnalyticsData;

final readonly class CachedPostAnalyticsResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<CachedPostAnalyticsData>  $posts
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $profile_username = null,
        public ?string $platform = null,
        public ?string $since = null,
        public ?string $until = null,
        public ?string $source = null,
        public array $posts = [],
        public ?int $limit = null,
        public ?string $next_cursor = null,
        public ?bool $has_more = null,
        public ?int $cached_posts_in_range = null,
        public ?int $published_posts_in_range = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            profile_username: self::stringOrNull($raw['profile_username'] ?? null),
            platform: self::stringOrNull($raw['platform'] ?? null),
            since: self::stringOrNull($raw['since'] ?? null),
            until: self::stringOrNull($raw['until'] ?? null),
            source: self::stringOrNull($raw['source'] ?? null),
            posts: self::listOf($raw['posts'] ?? null, static fn (array $item): CachedPostAnalyticsData => CachedPostAnalyticsData::fromArray($item)),
            limit: self::intOrNull($raw['limit'] ?? null),
            next_cursor: self::stringOrNull($raw['next_cursor'] ?? null),
            has_more: self::boolOrNull($raw['has_more'] ?? null),
            cached_posts_in_range: self::intOrNull($raw['cached_posts_in_range'] ?? null),
            published_posts_in_range: self::intOrNull($raw['published_posts_in_range'] ?? null),
        );
    }
}
