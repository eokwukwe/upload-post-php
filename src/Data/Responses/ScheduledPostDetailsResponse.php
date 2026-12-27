<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Enums\ScheduledPostType;

final readonly class ScheduledPostDetailsResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<string>  $platforms
     * @param  array<int|string, mixed>  $form  Stored upload options as the upload endpoints received them
     * @param  list<string>  $media_urls
     * @param  list<string>  $kept_files
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $job_id = null,
        public ?ScheduledPostType $post_type = null,
        public ?string $profile_username = null,
        public array $platforms = [],
        public ?string $scheduled_date = null,
        public ?string $original_timezone = null,
        public array $form = [],
        public array $media_urls = [],
        public ?string $thumbnail_url = null,
        public ?string $cover_preview_url = null,
        public array $kept_files = [],
        public ?bool $editable = null,
        public ?string $not_editable_reason = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            raw: $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            job_id: self::stringOrNull($raw['job_id'] ?? null),
            post_type: ScheduledPostType::tryFrom(self::stringOrNull($raw['post_type'] ?? null) ?? ''),
            profile_username: self::stringOrNull($raw['profile_username'] ?? null),
            platforms: self::stringsOf($raw['platforms'] ?? null),
            scheduled_date: self::stringOrNull($raw['scheduled_date'] ?? null),
            original_timezone: self::stringOrNull($raw['original_timezone'] ?? null),
            form: self::arrayOrEmpty($raw['form'] ?? null),
            media_urls: self::stringsOf($raw['media_urls'] ?? null),
            thumbnail_url: self::stringOrNull($raw['thumbnail_url'] ?? null),
            cover_preview_url: self::stringOrNull($raw['cover_preview_url'] ?? null),
            kept_files: self::stringsOf($raw['kept_files'] ?? null),
            editable: self::boolOrNull($raw['editable'] ?? null),
            not_editable_reason: self::stringOrNull($raw['not_editable_reason'] ?? null),
        );
    }
}
