<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Platforms;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\FacebookMediaType;
use Softgeng\UploadPost\Enums\FacebookUnpublishedContentType;
use Softgeng\UploadPost\Enums\FacebookVideoState;
use Softgeng\UploadPost\Enums\UploadType;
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
    ) {
        $this->validateTargeting($facebook_targeting, 'facebook_targeting');
        $this->validateTargeting($facebook_feed_targeting, 'facebook_feed_targeting');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);

        return new self(
            facebook_page_id: self::stringOrNull($data['facebook_page_id'] ?? null),
            video_state: self::requestEnum($data['video_state'] ?? null, 'video_state', FacebookVideoState::class),
            facebook_media_type: self::requestEnum($data['facebook_media_type'] ?? null, 'facebook_media_type', FacebookMediaType::class),
            facebook_link_url: self::stringOrNull($data['facebook_link_url'] ?? null),
            facebook_collaborators: self::stringListOrStringOrNull($data['facebook_collaborators'] ?? null),
            facebook_is_ai_generated: self::requestBool($data['facebook_is_ai_generated'] ?? null, 'facebook_is_ai_generated'),
            facebook_unpublished_content_type: self::requestEnum($data['facebook_unpublished_content_type'] ?? null, 'facebook_unpublished_content_type', FacebookUnpublishedContentType::class),
            facebook_no_story: self::requestBool($data['facebook_no_story'] ?? null, 'facebook_no_story'),
            facebook_secret: self::requestBool($data['facebook_secret'] ?? null, 'facebook_secret'),
            facebook_alt_text: self::stringListOrStringOrNull($data['facebook_alt_text'] ?? null),
            facebook_place_id: self::stringOrNull($data['facebook_place_id'] ?? null),
            facebook_targeting: self::targeting($data['facebook_targeting'] ?? null, 'facebook_targeting'),
            facebook_feed_targeting: self::targeting($data['facebook_feed_targeting'] ?? null, 'facebook_feed_targeting'),
            facebook_call_to_action: self::arrayOrStringOrNull($data['facebook_call_to_action'] ?? null),
            facebook_child_attachments: self::arrayListOrStringOrNull($data['facebook_child_attachments'] ?? null),
            facebook_multi_share_end_card: self::requestBool($data['facebook_multi_share_end_card'] ?? null, 'facebook_multi_share_end_card'),
            facebook_title: self::stringOrNull($data['facebook_title'] ?? null),
            facebook_description: self::stringOrNull($data['facebook_description'] ?? null),
            facebook_first_comment: self::stringOrNull($data['facebook_first_comment'] ?? null),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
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
    }

    public function validateForPhotos(): void
    {
        $this->validateMediaType($this->facebook_media_type, ['POSTS', 'STORIES'], 'Facebook photo');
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

        if ($type !== UploadType::Text) {
            $payload->field('facebook_media_type', $this->facebook_media_type);
            $payload->field('facebook_description', $this->facebook_description);
            $payload->field('facebook_no_story', $this->facebook_no_story);
            $payload->field('facebook_secret', $this->facebook_secret);
        }
        $payload->field('facebook_title', $this->facebook_title);
        $payload->field('facebook_first_comment', $this->facebook_first_comment);
        $payload->json('facebook_targeting', $this->facebook_targeting);
        $payload->json('facebook_feed_targeting', $this->facebook_feed_targeting);

        if ($type === UploadType::Video) {
            $payload->field('video_state', $this->video_state);
            $payload->field('facebook_collaborators[]', $this->facebook_collaborators);
            $payload->field('facebook_is_ai_generated', $this->facebook_is_ai_generated);
            $payload->field('facebook_unpublished_content_type', $this->facebook_unpublished_content_type);
        } else {
            $payload->field('facebook_place_id', $this->facebook_place_id);
        }

        if ($type === UploadType::Photos) {
            $payload->json('facebook_alt_text', $this->facebook_alt_text);
        }

        if ($type === UploadType::Text) {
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
        return is_array($value) ? $value : self::stringOrNull($value);
    }

    /**
     * @return list<array<string, mixed>>|string|null
     */
    private static function arrayListOrStringOrNull(mixed $value): array|string|null
    {
        if (! is_array($value)) {
            return self::stringOrNull($value);
        }

        return array_values(array_filter($value, is_array(...)));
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
        if ($value === [] || array_filter(array_keys($value), 'is_int')) {
            throw new InvalidArgumentException("{$field} must be an associative array.");
        }
    }
}
