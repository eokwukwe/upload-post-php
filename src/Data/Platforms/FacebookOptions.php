<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Platforms;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\FacebookBackdatedTimeGranularity;
use Softgeng\UploadPost\Enums\FacebookLongReel;
use Softgeng\UploadPost\Enums\FacebookMediaType;
use Softgeng\UploadPost\Enums\FacebookUnpublishedContentType;
use Softgeng\UploadPost\Enums\FacebookVideoState;
use Softgeng\UploadPost\Enums\UploadType;
use Softgeng\UploadPost\Support\Media;
use Softgeng\UploadPost\Support\MultipartPayload;

final readonly class FacebookOptions
{
    use InteractsWithData;

    /**
     * @param  list<string>  $facebook_collaborators
     * @param  list<string>  $facebook_alt_text
     * @param  array<string, mixed>  $facebook_targeting
     * @param  array<string, mixed>  $facebook_feed_targeting
     * @param  array<string, mixed>  $facebook_call_to_action
     * @param  list<array<string, mixed>>  $facebook_child_attachments
     */
    public function __construct(
        public ?string $facebook_page_id = null,
        public ?FacebookVideoState $video_state = null,
        public ?FacebookMediaType $facebook_media_type = null,
        public ?string $facebook_link_url = null,
        public string|array|null $facebook_collaborators = null,
        public ?bool $facebook_is_ai_generated = null,
        public ?FacebookUnpublishedContentType $facebook_unpublished_content_type = null,
        public ?bool $facebook_no_story = null,
        public ?bool $facebook_secret = null,
        public string|array|null $facebook_alt_text = null,
        public ?string $facebook_place_id = null,
        public ?array $facebook_targeting = null,
        public ?array $facebook_feed_targeting = null,
        public string|array|null $facebook_call_to_action = null,
        public string|array|null $facebook_child_attachments = null,
        public ?bool $facebook_multi_share_end_card = null,
        public ?string $facebook_title = null,
        public ?string $facebook_description = null,
        public ?string $facebook_first_comment = null,
        public ?string $facebook_sponsor_id = null,
        public ?FacebookLongReel $facebook_long_reel = null,
        public string|object|null $facebook_thumbnail = null,
        public ?string $facebook_backdated_time = null,
        public ?FacebookBackdatedTimeGranularity $facebook_backdated_time_granularity = null,
    ) {
        if ($facebook_sponsor_id !== null && ! ctype_digit($facebook_sponsor_id)) {
            throw new InvalidArgumentException('facebook_sponsor_id must be numeric.');
        }
        if ($facebook_backdated_time !== null) {
            $timestamp = ctype_digit($facebook_backdated_time) ? (int) $facebook_backdated_time : strtotime($facebook_backdated_time);
            if ((! ctype_digit($facebook_backdated_time) && (! self::isIso8601Date($facebook_backdated_time) || date_parse($facebook_backdated_time)['warning_count'])) || $timestamp === false || $timestamp >= time()) {
                throw new InvalidArgumentException('facebook_backdated_time must be a past Unix timestamp or ISO 8601 date.');
            }
        } elseif ($facebook_backdated_time_granularity instanceof FacebookBackdatedTimeGranularity) {
            throw new InvalidArgumentException('facebook_backdated_time_granularity requires facebook_backdated_time.');
        }
        $this->validateTargeting($facebook_targeting, 'facebook_targeting');
        $this->validateTargeting($facebook_feed_targeting, 'facebook_feed_targeting');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);
        foreach (['facebook_sponsor_id', 'facebook_backdated_time'] as $key) {
            if (isset($data[$key]) && ! is_string($data[$key]) && ! is_int($data[$key])) {
                throw new InvalidArgumentException("Invalid {$key}.");
            }
        }
        if (isset($data['facebook_thumbnail']) && ! is_string($data['facebook_thumbnail']) && ! is_object($data['facebook_thumbnail'])) {
            throw new InvalidArgumentException('Invalid facebook_thumbnail.');
        }

        return new self(
            facebook_page_id: self::requestString($data['facebook_page_id'] ?? null, 'facebook_page_id'),
            video_state: self::requestEnum($data['video_state'] ?? null, 'video_state', FacebookVideoState::class),
            facebook_media_type: self::requestEnum($data['facebook_media_type'] ?? null, 'facebook_media_type', FacebookMediaType::class),
            facebook_link_url: self::requestString($data['facebook_link_url'] ?? null, 'facebook_link_url'),
            facebook_collaborators: self::stringListOrStringOrNull($data['facebook_collaborators'] ?? null, 'facebook_collaborators'),
            facebook_is_ai_generated: self::requestBool($data['facebook_is_ai_generated'] ?? null, 'facebook_is_ai_generated'),
            facebook_unpublished_content_type: self::requestEnum($data['facebook_unpublished_content_type'] ?? null, 'facebook_unpublished_content_type', FacebookUnpublishedContentType::class),
            facebook_no_story: self::requestBool($data['facebook_no_story'] ?? null, 'facebook_no_story'),
            facebook_secret: self::requestBool($data['facebook_secret'] ?? null, 'facebook_secret'),
            facebook_alt_text: self::stringListOrStringOrNull($data['facebook_alt_text'] ?? null, 'facebook_alt_text'),
            facebook_place_id: self::requestString($data['facebook_place_id'] ?? null, 'facebook_place_id'),
            facebook_targeting: self::targeting($data['facebook_targeting'] ?? null, 'facebook_targeting'),
            facebook_feed_targeting: self::targeting($data['facebook_feed_targeting'] ?? null, 'facebook_feed_targeting'),
            facebook_call_to_action: self::arrayOrStringOrNull($data['facebook_call_to_action'] ?? null),
            facebook_child_attachments: self::arrayListOrStringOrNull($data['facebook_child_attachments'] ?? null),
            facebook_multi_share_end_card: self::requestBool($data['facebook_multi_share_end_card'] ?? null, 'facebook_multi_share_end_card'),
            facebook_title: self::requestString($data['facebook_title'] ?? null, 'facebook_title'),
            facebook_description: self::requestString($data['facebook_description'] ?? null, 'facebook_description'),
            facebook_first_comment: self::requestString($data['facebook_first_comment'] ?? null, 'facebook_first_comment'),
            facebook_sponsor_id: isset($data['facebook_sponsor_id']) ? (string) $data['facebook_sponsor_id'] : null,
            facebook_long_reel: self::requestEnum($data['facebook_long_reel'] ?? null, 'facebook_long_reel', FacebookLongReel::class),
            facebook_thumbnail: $data['facebook_thumbnail'] ?? null,
            facebook_backdated_time: isset($data['facebook_backdated_time']) ? (string) $data['facebook_backdated_time'] : null,
            facebook_backdated_time_granularity: self::requestEnum($data['facebook_backdated_time_granularity'] ?? null, 'facebook_backdated_time_granularity', FacebookBackdatedTimeGranularity::class),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'facebook_sponsor_id' => $this->facebook_sponsor_id,
            'facebook_backdated_time' => $this->facebook_backdated_time,
            'facebook_backdated_time_granularity' => $this->facebook_backdated_time_granularity?->value,
            'facebook_long_reel' => $this->facebook_long_reel?->value,
            'facebook_thumbnail' => $this->facebook_thumbnail,
            'facebook_page_id' => $this->facebook_page_id,
            'video_state' => self::enumValue($this->video_state),
            'facebook_media_type' => self::enumValue($this->facebook_media_type),
            'facebook_link_url' => $this->facebook_link_url,
            'facebook_collaborators' => $this->facebook_collaborators,
            'facebook_is_ai_generated' => $this->facebook_is_ai_generated,
            'facebook_unpublished_content_type' => self::enumValue($this->facebook_unpublished_content_type),
            'facebook_no_story' => $this->facebook_no_story,
            'facebook_secret' => $this->facebook_secret,
            'facebook_alt_text' => $this->facebook_alt_text,
            'facebook_place_id' => $this->facebook_place_id,
            'facebook_targeting' => $this->facebook_targeting,
            'facebook_feed_targeting' => $this->facebook_feed_targeting,
            'facebook_call_to_action' => $this->facebook_call_to_action,
            'facebook_child_attachments' => $this->facebook_child_attachments,
            'facebook_multi_share_end_card' => $this->facebook_multi_share_end_card,
            'facebook_title' => $this->facebook_title,
            'facebook_description' => $this->facebook_description,
            'facebook_first_comment' => $this->facebook_first_comment,
        ]);
    }

    public function validateForVideo(): void
    {
        $this->validateMediaType($this->facebook_media_type, ['REELS', 'STORIES', 'VIDEO'], 'Facebook video');
        if ($this->facebook_sponsor_id !== null && $this->facebook_media_type !== FacebookMediaType::Video) {
            throw new InvalidArgumentException('facebook_sponsor_id requires Facebook VIDEO.');
        }
        if ($this->facebook_secret !== null && $this->facebook_media_type !== FacebookMediaType::Video) {
            throw new InvalidArgumentException('facebook_secret requires Facebook VIDEO.');
        }
        if ($this->facebook_long_reel instanceof FacebookLongReel && ($this->facebook_media_type ?? FacebookMediaType::Reels) !== FacebookMediaType::Reels) {
            throw new InvalidArgumentException('facebook_long_reel requires Facebook REELS.');
        }
        if ($this->facebook_thumbnail !== null) {
            $file = $this->facebook_thumbnail instanceof Media ? $this->facebook_thumbnail : Media::from($this->facebook_thumbnail);
            $file->validate('facebook_thumbnail');
            if ($file->isUrl() || $this->facebook_media_type === FacebookMediaType::Stories) {
                throw new InvalidArgumentException('facebook_thumbnail requires a local file for VIDEO or REELS.');
            }
            $path = $file->value;
            if (is_object($path) && method_exists($path, 'getRealPath')) {
                $path = $path->getRealPath();
            }
            $image = is_string($path) && filesize($path) <= 10 * 1024 * 1024 ? @getimagesize($path) : false;
            if ($image === false || ! in_array($image[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
                throw new InvalidArgumentException('facebook_thumbnail must be a JPG or PNG up to 10 MB.');
            }
        }
    }

    public function validateForPhotos(): void
    {
        $this->validateMediaType($this->facebook_media_type, ['POSTS', 'STORIES'], 'Facebook photo');
        if ($this->facebook_sponsor_id !== null && $this->facebook_media_type === FacebookMediaType::Stories) {
            throw new InvalidArgumentException('facebook_sponsor_id is unavailable on Stories.');
        }
        if ($this->facebook_secret !== null) {
            throw new InvalidArgumentException('facebook_secret is only supported on Facebook video uploads.');
        }
    }

    public function validateForText(?string $linkUrl): void
    {
        $hasCallToAction = is_array($this->facebook_call_to_action)
            ? $this->facebook_call_to_action !== []
            : $this->hasText($this->facebook_call_to_action);

        if (
            $hasCallToAction
            && ! $this->hasText($this->facebook_link_url)
            && ! $this->hasText($linkUrl)
        ) {
            throw new InvalidArgumentException('facebook_call_to_action requires facebook_link_url or link_url.');
        }
    }

    public function addTo(MultipartPayload $payload, UploadType $type): void
    {
        $payload->field('facebook_page_id', $this->facebook_page_id);
        $payload->field('facebook_sponsor_id', $this->facebook_sponsor_id);
        if ($type === UploadType::Text || $this->facebook_media_type !== FacebookMediaType::Stories) {
            $payload->field('facebook_place_id', $this->facebook_place_id);
        }

        if ($type !== UploadType::Text) {
            $payload->field('facebook_media_type', $this->facebook_media_type);
            $payload->field('facebook_description', $this->facebook_description);
            $payload->field('facebook_no_story', $this->facebook_no_story);
        }
        $payload->field('facebook_title', $this->facebook_title);
        $payload->field('facebook_first_comment', $this->facebook_first_comment);
        $payload->json('facebook_targeting', $this->facebook_targeting);
        $payload->json('facebook_feed_targeting', $this->facebook_feed_targeting);

        if ($type === UploadType::Video) {
            $payload->field('facebook_long_reel', $this->facebook_long_reel);
            if ($this->facebook_thumbnail !== null) {
                $payload->media('facebook_thumbnail', $this->facebook_thumbnail instanceof Media ? $this->facebook_thumbnail : Media::from($this->facebook_thumbnail));
            }
            $payload->field('video_state', $this->video_state);
            $payload->field('facebook_secret', $this->facebook_secret);
            $payload->field('facebook_collaborators[]', $this->facebook_collaborators);
            $payload->field('facebook_is_ai_generated', $this->facebook_is_ai_generated);
            $payload->field('facebook_unpublished_content_type', $this->facebook_unpublished_content_type);
        }

        if ($type === UploadType::Photos) {
            $payload->json('facebook_alt_text', $this->facebook_alt_text);
        }

        if ($type === UploadType::Text) {
            $payload->field('facebook_backdated_time', $this->facebook_backdated_time);
            $payload->field('facebook_backdated_time_granularity', $this->facebook_backdated_time_granularity);
            $payload->field('facebook_link_url', $this->facebook_link_url);
            $payload->json('facebook_call_to_action', $this->facebook_call_to_action);
            $payload->json('facebook_child_attachments', $this->facebook_child_attachments);
            $payload->field('facebook_multi_share_end_card', $this->facebook_multi_share_end_card);
        }
    }

    /** @return array<string, mixed>|null */
    private static function targeting(mixed $value, string $field): ?array
    {
        if ($value === null) {
            return null;
        }
        if (is_string($value)) {
            $value = json_decode($value, true);
        }
        if (! is_array($value)) {
            throw new InvalidArgumentException("{$field} must be a JSON object or associative array.");
        }

        return $value;
    }

    /**
     * @return array<array-key, mixed>|string|null
     */
    private static function arrayOrStringOrNull(mixed $value): array|string|null
    {
        return is_array($value) ? $value : self::requestString($value, 'facebook_call_to_action');
    }

    /**
     * @return list<array<string, mixed>>|string|null
     */
    private static function arrayListOrStringOrNull(mixed $value): array|string|null
    {
        if (! is_array($value)) {
            return self::requestString($value, 'facebook_child_attachments');
        }

        foreach ($value as $attachment) {
            if (! is_array($attachment)) {
                throw new InvalidArgumentException('facebook_child_attachments must contain arrays.');
            }
        }

        return array_values($value);
    }

    /** @param array<array-key, mixed>|null $value */
    private function validateTargeting(?array $value, string $field): void
    {
        if ($value === null) {
            return;
        }
        if ($this->facebook_media_type === FacebookMediaType::Stories) {
            throw new InvalidArgumentException("{$field} is not supported for Facebook Stories.");
        }
        if ($value === [] || array_filter(array_keys($value), is_int(...))) {
            throw new InvalidArgumentException("{$field} must be an associative array.");
        }
    }
}
