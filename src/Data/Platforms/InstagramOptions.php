<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Platforms;

use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\InstagramMediaType;
use Softgeng\UploadPost\Enums\InstagramShareMode;

final readonly class InstagramOptions
{
    use InteractsWithData;

    /**
     * @param  list<string>  $instagram_alt_text
     */
    public function __construct(
        public ?InstagramMediaType $media_type = null,
        public ?string $collaborators = null,
        public ?string $user_tags = null,
        public ?string $location_id = null,
        public ?InstagramShareMode $share_mode = null,
        public ?bool $share_to_feed = null,
        public ?string $cover_url = null,
        public string|object|null $cover_image = null,
        public ?string $audio_name = null,
        public ?string $thumb_offset = null,
        public string|array|null $instagram_alt_text = null,
        public ?string $instagram_title = null,
        public ?string $instagram_first_comment = null,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);

        return new self(
            media_type: self::requestEnum($data['media_type'] ?? null, 'media_type', InstagramMediaType::class),
            collaborators: self::stringOrNull($data['collaborators'] ?? null),
            user_tags: self::stringOrNull($data['user_tags'] ?? null),
            location_id: self::stringOrNull($data['location_id'] ?? null),
            share_mode: self::requestEnum($data['share_mode'] ?? null, 'share_mode', InstagramShareMode::class),
            share_to_feed: self::requestBool($data['share_to_feed'] ?? null, 'share_to_feed'),
            cover_url: self::stringOrNull($data['cover_url'] ?? null),
            cover_image: self::mediaInputOrNull($data['cover_image'] ?? null),
            audio_name: self::stringOrNull($data['audio_name'] ?? null),
            thumb_offset: self::stringOrNull($data['thumb_offset'] ?? null),
            instagram_alt_text: self::stringListOrStringOrNull($data['instagram_alt_text'] ?? null),
            instagram_title: self::stringOrNull($data['instagram_title'] ?? null),
            instagram_first_comment: self::stringOrNull($data['instagram_first_comment'] ?? null),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'media_type' => self::enumValue($this->media_type),
            'collaborators' => $this->collaborators,
            'user_tags' => $this->user_tags,
            'location_id' => $this->location_id,
            'share_mode' => self::enumValue($this->share_mode),
            'share_to_feed' => $this->share_to_feed,
            'cover_url' => $this->cover_url,
            'cover_image' => $this->cover_image,
            'audio_name' => $this->audio_name,
            'thumb_offset' => $this->thumb_offset,
            'instagram_alt_text' => $this->instagram_alt_text,
            'instagram_title' => $this->instagram_title,
            'instagram_first_comment' => $this->instagram_first_comment,
        ]);
    }
}
