<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class QueuePreviewSlotData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<QueueSlotPostData>  $scheduled_posts
     * @param  QueueSlotPostData|null  $scheduled_post  First post of the slot, kept by the API for backward compatibility
     */
    public function __construct(
        array $raw,
        public ?string $datetime_utc = null,
        public ?string $datetime_local = null,
        public ?bool $available = null,
        public ?int $post_count = null,
        public ?int $max_posts_per_slot = null,
        public ?bool $is_full = null,
        public ?bool $manually_full = null,
        public array $scheduled_posts = [],
        public ?QueueSlotPostData $scheduled_post = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $first = $raw['scheduled_post'] ?? null;

        return new self(
            $raw,
            datetime_utc: self::stringOrNull($raw['datetime_utc'] ?? null),
            datetime_local: self::stringOrNull($raw['datetime_local'] ?? null),
            available: self::boolOrNull($raw['available'] ?? null),
            post_count: self::intOrNull($raw['post_count'] ?? null),
            max_posts_per_slot: self::intOrNull($raw['max_posts_per_slot'] ?? null),
            is_full: self::boolOrNull($raw['is_full'] ?? null),
            manually_full: self::boolOrNull($raw['manually_full'] ?? null),
            scheduled_posts: self::listOf($raw['scheduled_posts'] ?? null, static fn (array $post): QueueSlotPostData => QueueSlotPostData::fromArray($post)),
            scheduled_post: is_array($first) ? QueueSlotPostData::fromArray($first) : null,
        );
    }
}
