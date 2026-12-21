<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Platforms;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\InstagramMediaType;
use Softgeng\UploadPost\Enums\InstagramShareMode;
use Softgeng\UploadPost\Enums\UploadType;
use Softgeng\UploadPost\Support\Media;
use Softgeng\UploadPost\Support\MultipartPayload;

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
    ) {
        $trial = $share_mode !== null && $share_mode !== InstagramShareMode::Custom;
        if ($media_type === InstagramMediaType::Stories && $share_mode !== null) {
            throw new InvalidArgumentException('share_mode is only available for Reels.');
        }
        if (($media_type === InstagramMediaType::Stories || $trial) && $share_to_feed !== null) {
            throw new InvalidArgumentException('share_to_feed is only available for regular Reels.');
        }
        if ($trial && $collaborators !== null) {
            throw new InvalidArgumentException('collaborators are not available for Trial Reels.');
        }
    }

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

    public function validateForVideo(): void
    {
        $this->validateMediaType($this->media_type, ['REELS', 'STORIES'], 'Instagram video');

        if (self::mediaIsUrl($this->cover_image)) {
            throw new InvalidArgumentException('URLs must use cover_url instead of cover_image for Instagram video uploads.');
        }
    }

    public function validateForPhotos(): void
    {
        $this->validateMediaType($this->media_type, ['IMAGE', 'STORIES'], 'Instagram photo');
        if ($this->share_mode !== null && $this->share_mode !== InstagramShareMode::Custom) {
            throw new InvalidArgumentException('Instagram Trial Reels require UploadVideoData. Use the video endpoint for share_mode.');
        }
    }

    /** @param list<mixed> $photos */
    public function addTo(MultipartPayload $payload, UploadType $type, array $photos = []): void
    {
        $payload->field('media_type', $this->media_type)
            ->field('collaborators', $this->collaborators)
            ->field('user_tags', $this->user_tags)
            ->field('location_id', $this->location_id);
        $singleVideo = count($photos) === 1 && self::isVideo(reset($photos));
        if ($type === UploadType::Video || $singleVideo) {
            $payload->field('share_to_feed', $this->share_to_feed)
                ->field('cover_url', $this->cover_url)
                ->field('audio_name', $this->audio_name)
                ->field('thumb_offset', $this->thumb_offset);
        }
        if ($type === UploadType::Video) {
            $payload->field('share_mode', $this->share_mode);
            if ($this->cover_image !== null) {
                $payload->media('cover_image', $this->cover_image instanceof Media ? $this->cover_image : Media::from($this->cover_image));
            }
        }
        $payload->field('instagram_title', $this->instagram_title);
        $payload->field('instagram_first_comment', $this->instagram_first_comment);

        if ($type === UploadType::Photos && ! $singleVideo) {
            $payload->json('instagram_alt_text', $this->instagram_alt_text);
        }
    }

    private static function isVideo(mixed $item): bool
    {
        $path = is_object($item) && method_exists($item, 'getRealPath') ? $item->getRealPath() : $item;
        if (is_string($path) && ! Media::from($path)->isUrl() && function_exists('mime_content_type') && is_file($path) && is_readable($path)) {
            $mime = mime_content_type($path);
            if (is_string($mime) && $mime !== 'application/octet-stream') {
                return str_starts_with($mime, 'video/');
            }
        }

        if (is_object($item)) {
            $item = method_exists($item, 'getClientOriginalName') ? $item->getClientOriginalName() : (method_exists($item, 'getFilename') ? $item->getFilename() : null);
        }

        // shortcut: extensionless URLs need an explicit media type if Upload-Post adds one.
        return is_string($item) && preg_match('/\.(mp4|mov|m4v|webm|avi|mkv)$/i', (string) parse_url($item, PHP_URL_PATH)) === 1;
    }
}
