<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Enums\ScheduledPostType;
use Softgeng\UploadPost\Support\Arr;

final readonly class ScheduledPostData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<string>  $platforms
     * @param  array<string, ScheduledPlatformContentData>  $platform_content
     * @param  array<int|string, mixed>  $fields
     */
    public function __construct(
        array $raw,
        public ?string $job_id = null,
        public ?string $scheduled_date = null,
        public ?ScheduledPostType $post_type = null,
        public ?string $profile_username = null,
        public ?string $title = null,
        public ?string $preview_url = null,
        public array $platforms = [],
        public ?string $external_id = null,
        public ?string $source_filename = null,
        public ?string $caption = null,
        public ?string $description = null,
        public array $platform_content = [],
        public array $fields = [],
        public ?bool $has_cover = null,
        public ?string $cover_preview_url = null,
        public ?bool $has_preview = null,
        public ?string $thumbnail_url = null,
        public ?bool $thumbnail_on_demand = null,
        public ?string $original_timezone = null,
        public ?string $original_scheduled_str = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            raw: $raw,
            job_id: self::stringOrNull(Arr::get($raw, 'job_id')),
            scheduled_date: self::stringOrNull(Arr::get($raw, 'scheduled_date')),
            post_type: ScheduledPostType::tryFrom(self::stringOrNull(Arr::get($raw, 'post_type')) ?? ''),
            profile_username: self::stringOrNull(Arr::get($raw, 'profile_username')),
            title: self::stringOrNull(Arr::get($raw, 'title')),
            preview_url: self::stringOrNull(Arr::get($raw, 'preview_url')),
            platforms: self::stringsOf(Arr::get($raw, 'platforms')),
            external_id: self::stringOrNull(Arr::get($raw, 'external_id')),
            source_filename: self::stringOrNull(Arr::get($raw, 'source_filename')),
            caption: self::stringOrNull(Arr::get($raw, 'caption')),
            description: self::stringOrNull(Arr::get($raw, 'description')),
            platform_content: self::platformContentFrom($raw['platform_content'] ?? null),
            fields: self::arrayOrEmpty(Arr::get($raw, 'fields')),
            has_cover: self::boolOrNull(Arr::get($raw, 'has_cover')),
            cover_preview_url: self::stringOrNull(Arr::get($raw, 'cover_preview_url')),
            has_preview: self::boolOrNull(Arr::get($raw, 'has_preview')),
            thumbnail_url: self::stringOrNull(Arr::get($raw, 'thumbnail_url')),
            thumbnail_on_demand: self::boolOrNull($raw['thumbnail_on_demand'] ?? null),
            original_timezone: self::stringOrNull(Arr::get($raw, 'original_timezone')),
            original_scheduled_str: self::stringOrNull(Arr::get($raw, 'original_scheduled_str')),
        );
    }

    /** @return array<string, ScheduledPlatformContentData> */
    private static function platformContentFrom(mixed $value): array
    {
        $content = [];
        foreach (self::arrayOrEmpty($value) as $platform => $entry) {
            if (is_string($platform) && is_array($entry)) {
                $content[$platform] = ScheduledPlatformContentData::fromArray($entry);
            }
        }

        return $content;
    }
}
