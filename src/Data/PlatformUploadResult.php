<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Enums\ThreadsCrossreshareStatus;
use Softgeng\UploadPost\Support\Arr;

final readonly class PlatformUploadResult extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<string>  $image_urns
     * @param  list<string>  $post_ids
     * @param  array<int|string, mixed>  $changes
     * @param  array<int|string, mixed>  $changes_per_image
     * @param  array<int|string, mixed>  $prevalidation_metadata
     * @param  list<string>  $warnings
     * @param  list<YouTubeSubtitleResultData>  $subtitles
     * @param  list<YouTubePlaylistResultData>  $playlists
     * @param  string|array<int|string, mixed>|null  $platform_post_id
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $platform = null,
        public ?string $status = null,
        public ?string $post_id = null,
        public ?string $publish_id = null,
        public ?string $url = null,
        public ?string $post_url = null,
        public ?string $message = null,
        public ?string $note = null,
        public ?string $error = null,
        public ?string $error_code = null,
        public ?string $upload_timestamp = null,
        public ?bool $skipped = null,
        public ?string $skip_reason = null,
        public ?string $failure_stage = null,
        public ?bool $thumbnail_set = null,
        public ?string $thumbnail_error = null,
        public ?bool $thumbnail_pending = null,
        public ?string $thumbnail_note = null,
        public ?string $restriction_reason = null,
        public ?string $restricted_until = null,
        public ?string $retry_at = null,
        public int|string|null $retry_after = null,
        public ?int $retry_after_seconds = null,
        public ?bool $fallback_to_inbox = null,
        public ?string $container_id = null,
        public ?string $video_urn = null,
        public ?string $video_reel_id = null,
        public ?string $video_id = null,
        public array $image_urns = [],
        public array $post_ids = [],
        public ?string $document_urn = null,
        public ?string $content_type = null,
        public ?int $file_size = null,
        public ?string $filename = null,
        public ?string $error_source = null,
        public ?int $linkedin_status = null,
        public ?bool $retryable = null,
        public ?string $article_id = null,
        public ?bool $draft = null,
        public ?bool $photos_were_processed = null,
        public ?bool $video_was_transcoded = null,
        public array $changes = [],
        public array $changes_per_image = [],
        public array $prevalidation_metadata = [],
        public ?bool $first_comment_posted = null,
        public ?bool $first_comment_posted_late = null,
        public array $warnings = [],
        public ?int $audience_count = null,
        public array $subtitles = [],
        public array $playlists = [],
        public ?FacebookCollaboratorsResultData $collaborators = null,
        public ?ThreadsCrossreshareStatus $crossreshare_to_ig_status = null,
        public ?RetryResultData $retried_in = null,
        public string|array|null $platform_post_id = null,
        public ?bool $post_id_resolved_late = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $retryAfter = Arr::get($raw, 'retry_after');

        return new self(
            raw: $raw,
            success: self::boolOrNull(Arr::get($raw, 'success')),
            platform: self::stringOrNull(Arr::get($raw, 'platform')),
            status: self::stringOrNull(Arr::get($raw, 'status')),
            post_id: self::stringOrNull(Arr::get($raw, 'post_id')),
            publish_id: self::stringOrNull(Arr::get($raw, 'publish_id')),
            url: self::stringOrNull(Arr::get($raw, 'url')),
            post_url: self::stringOrNull(Arr::get($raw, 'post_url')),
            message: self::stringOrNull(Arr::get($raw, 'message')),
            note: self::stringOrNull(Arr::get($raw, 'note')),
            error: self::stringOrNull(Arr::get($raw, 'error')),
            error_code: self::stringOrNull(Arr::get($raw, 'error_code')),
            upload_timestamp: self::stringOrNull(Arr::get($raw, 'upload_timestamp')),
            skipped: self::boolOrNull(Arr::get($raw, 'skipped')),
            skip_reason: self::stringOrNull(Arr::get($raw, 'skip_reason')),
            failure_stage: self::stringOrNull(Arr::get($raw, 'failure_stage')),
            thumbnail_set: self::boolOrNull(Arr::get($raw, 'thumbnail_set')),
            thumbnail_error: self::stringOrNull(Arr::get($raw, 'thumbnail_error')),
            thumbnail_pending: self::boolOrNull(Arr::get($raw, 'thumbnail_pending')),
            thumbnail_note: self::stringOrNull(Arr::get($raw, 'thumbnail_note')),
            restriction_reason: self::stringOrNull(Arr::get($raw, 'restriction_reason')),
            restricted_until: self::stringOrNull(Arr::get($raw, 'restricted_until')),
            retry_at: self::stringOrNull(Arr::get($raw, 'retry_at')),
            retry_after: self::intOrNull($retryAfter) ?? self::stringOrNull($retryAfter),
            retry_after_seconds: self::intOrNull(Arr::get($raw, 'retry_after_seconds')),
            fallback_to_inbox: self::boolOrNull(Arr::get($raw, 'fallback_to_inbox')),
            container_id: self::stringOrNull(Arr::get($raw, 'container_id')),
            video_urn: self::stringOrNull(Arr::get($raw, 'video_urn')),
            video_reel_id: self::stringOrNull(Arr::get($raw, 'video_reel_id')),
            video_id: self::stringOrNull(Arr::get($raw, 'video_id')),
            image_urns: self::stringsOf(Arr::get($raw, 'image_urns')),
            post_ids: self::stringsOf(Arr::get($raw, 'post_ids')),
            document_urn: self::stringOrNull(Arr::get($raw, 'document_urn')),
            content_type: self::stringOrNull(Arr::get($raw, 'content_type')),
            file_size: self::intOrNull(Arr::get($raw, 'file_size')),
            filename: self::stringOrNull(Arr::get($raw, 'filename')),
            error_source: self::stringOrNull(Arr::get($raw, 'error_source')),
            linkedin_status: self::intOrNull(Arr::get($raw, 'linkedin_status')),
            retryable: self::boolOrNull(Arr::get($raw, 'retryable')),
            article_id: self::stringOrNull(Arr::get($raw, 'article_id')),
            draft: self::boolOrNull(Arr::get($raw, 'draft')),
            photos_were_processed: self::boolOrNull(Arr::get($raw, 'photos_were_processed')),
            video_was_transcoded: self::boolOrNull(Arr::get($raw, 'video_was_transcoded')),
            changes: self::arrayOrEmpty(Arr::get($raw, 'changes')),
            changes_per_image: self::arrayOrEmpty(Arr::get($raw, 'changes_per_image')),
            prevalidation_metadata: self::arrayOrEmpty(Arr::get($raw, 'prevalidation_metadata')),
            first_comment_posted: self::boolOrNull(Arr::get($raw, 'first_comment_posted')),
            first_comment_posted_late: self::boolOrNull(Arr::get($raw, 'first_comment_posted_late')),
            warnings: self::stringsOf(Arr::get($raw, 'warnings')),
            audience_count: self::intOrNull(Arr::get($raw, 'audience_count')),
            subtitles: self::listOf($raw['subtitles'] ?? null, YouTubeSubtitleResultData::fromArray(...)),
            playlists: self::listOf($raw['playlists'] ?? null, YouTubePlaylistResultData::fromArray(...)),
            collaborators: is_array($raw['collaborators'] ?? null) ? FacebookCollaboratorsResultData::fromArray($raw['collaborators']) : null,
            crossreshare_to_ig_status: ThreadsCrossreshareStatus::tryFrom(self::stringOrNull($raw['crossreshare_to_ig_status'] ?? null) ?? ''),
            retried_in: is_array($raw['retried_in'] ?? null) ? RetryResultData::fromArray($raw['retried_in']) : null,
            platform_post_id: self::platformPostId($raw['platform_post_id'] ?? null),
            post_id_resolved_late: self::boolOrNull($raw['post_id_resolved_late'] ?? null),
        );
    }
}
