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
     * @param  array<array-key,string>|string|null  $instagram_poll
     * @param  list<string|int>|string|null  $instagram_sponsor_ids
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
        public ?string $instagram_description = null,
        public array|string|null $instagram_poll = null,
        public ?bool $instagram_poll_extended = null,
        public ?bool $instagram_comment_prompt = null,
        public ?bool $instagram_paid_partnership = null,
        public array|string|null $instagram_sponsor_ids = null,
        public ?string $instagram_audio_id = null,
        public ?int $instagram_audio_volume = null,
        public ?int $instagram_video_volume = null,
    ) {
        if ($instagram_poll !== null) {
            $options = is_string($instagram_poll) ? json_decode($instagram_poll, true) : $instagram_poll;
            if (! is_array($options) || count($options) < 2 || count($options) > 4 || (! array_is_list($options) && (! isset($options['option_a'], $options['option_b']) || array_diff(array_keys($options), ['option_a', 'option_b', 'option_c', 'option_d'])))) {
                throw new InvalidArgumentException('instagram_poll requires 2-4 options.');
            }
            foreach ($options as $option) {
                if (! is_string($option) || trim($option) === '' || mb_strlen($option) > 25) {
                    throw new InvalidArgumentException('instagram_poll options must be 1-25 characters.');
                }
            }
            if ($instagram_comment_prompt) {
                throw new InvalidArgumentException('instagram_comment_prompt conflicts with instagram_poll.');
            }
        } elseif ($instagram_poll_extended !== null) {
            throw new InvalidArgumentException('instagram_poll_extended requires instagram_poll.');
        }
        if ($instagram_sponsor_ids !== null) {
            $ids = $instagram_sponsor_ids;
            if (is_string($ids)) {
                $ids = str_starts_with(ltrim($ids), '[') ? json_decode($ids, false, 512, JSON_BIGINT_AS_STRING) : array_map(trim(...), explode(',', $ids));
            }
            if (! is_array($ids) || ! array_is_list($ids) || ! $ids || count($ids) > 2 || $instagram_paid_partnership === false) {
                throw new InvalidArgumentException('instagram_sponsor_ids requires 1-2 brands and conflicts with instagram_paid_partnership=false.');
            }
            foreach ($ids as $id) {
                if ((! is_int($id) && ! is_string($id)) || ! ctype_digit((string) $id)) {
                    throw new InvalidArgumentException('instagram_sponsor_ids must be numeric.');
                }
            }
            if (count(array_unique($ids)) !== count($ids)) {
                throw new InvalidArgumentException('instagram_sponsor_ids must be distinct.');
            }
        }
        if ($media_type === InstagramMediaType::Stories && ($instagram_poll !== null || $instagram_comment_prompt || $instagram_paid_partnership || $instagram_sponsor_ids !== null)) {
            throw new InvalidArgumentException('instagram_poll, instagram_comment_prompt, instagram_paid_partnership and instagram_sponsor_ids are unavailable on Stories.');
        }
        if ($instagram_audio_id !== null && (! ctype_digit($instagram_audio_id) || ($media_type ?? InstagramMediaType::Reels) !== InstagramMediaType::Reels)) {
            throw new InvalidArgumentException('instagram_audio_id must be numeric and is only available for Reels.');
        }
        foreach (['instagram_audio_volume' => $instagram_audio_volume, 'instagram_video_volume' => $instagram_video_volume] as $field => $volume) {
            if ($volume !== null && ($instagram_audio_id === null || $volume < 1 || $volume > 100)) {
                throw new InvalidArgumentException("{$field} requires instagram_audio_id and a value from 1 to 100.");
            }
        }
        $trial = $share_mode instanceof InstagramShareMode && $share_mode !== InstagramShareMode::Custom;
        if ($media_type === InstagramMediaType::Stories && $share_mode instanceof InstagramShareMode) {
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
        foreach (['instagram_audio_volume', 'instagram_video_volume', 'instagram_audio_id'] as $field) {
            if (isset($data[$field]) && ! is_int($data[$field]) && (! is_string($data[$field]) || ! ctype_digit($data[$field]))) {
                throw new InvalidArgumentException("{$field} must be an integer.");
            }
        }
        foreach (['instagram_poll', 'instagram_sponsor_ids'] as $field) {
            if (isset($data[$field]) && ! is_string($data[$field]) && ! is_array($data[$field])) {
                throw new InvalidArgumentException("Invalid {$field}.");
            }
        }
        if (isset($data['instagram_description']) && ! is_string($data['instagram_description'])) {
            throw new InvalidArgumentException('instagram_description must be a string.');
        }

        return new self(
            media_type: self::requestEnum($data['media_type'] ?? null, 'media_type', InstagramMediaType::class),
            collaborators: self::requestString($data['collaborators'] ?? null, 'collaborators'),
            user_tags: self::requestString($data['user_tags'] ?? null, 'user_tags'),
            location_id: self::requestString($data['location_id'] ?? null, 'location_id'),
            share_mode: self::requestEnum($data['share_mode'] ?? null, 'share_mode', InstagramShareMode::class),
            share_to_feed: self::requestBool($data['share_to_feed'] ?? null, 'share_to_feed'),
            cover_url: self::requestString($data['cover_url'] ?? null, 'cover_url'),
            cover_image: self::mediaInputOrNull($data['cover_image'] ?? null, 'cover_image'),
            audio_name: self::requestString($data['audio_name'] ?? null, 'audio_name'),
            thumb_offset: self::requestString($data['thumb_offset'] ?? null, 'thumb_offset'),
            instagram_alt_text: self::stringListOrStringOrNull($data['instagram_alt_text'] ?? null, 'instagram_alt_text'),
            instagram_title: self::requestString($data['instagram_title'] ?? null, 'instagram_title'),
            instagram_first_comment: self::requestString($data['instagram_first_comment'] ?? null, 'instagram_first_comment'),
            instagram_description: $data['instagram_description'] ?? null,
            instagram_poll: $data['instagram_poll'] ?? null,
            instagram_poll_extended: self::requestBool($data['instagram_poll_extended'] ?? null, 'instagram_poll_extended'),
            instagram_comment_prompt: self::requestBool($data['instagram_comment_prompt'] ?? null, 'instagram_comment_prompt'),
            instagram_paid_partnership: self::requestBool($data['instagram_paid_partnership'] ?? null, 'instagram_paid_partnership'),
            instagram_sponsor_ids: $data['instagram_sponsor_ids'] ?? null,
            instagram_audio_id: isset($data['instagram_audio_id']) ? (string) $data['instagram_audio_id'] : null,
            instagram_audio_volume: isset($data['instagram_audio_volume']) ? (int) $data['instagram_audio_volume'] : null,
            instagram_video_volume: isset($data['instagram_video_volume']) ? (int) $data['instagram_video_volume'] : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'instagram_description' => $this->instagram_description,
            'instagram_poll' => $this->instagram_poll,
            'instagram_poll_extended' => $this->instagram_poll_extended,
            'instagram_comment_prompt' => $this->instagram_comment_prompt,
            'instagram_paid_partnership' => $this->instagram_paid_partnership,
            'instagram_sponsor_ids' => $this->instagram_sponsor_ids,
            'instagram_audio_id' => $this->instagram_audio_id,
            'instagram_audio_volume' => $this->instagram_audio_volume,
            'instagram_video_volume' => $this->instagram_video_volume,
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

    public function validateForPhotos(int $photoCount = 1): void
    {
        $this->validateMediaType($this->media_type, ['IMAGE', 'STORIES'], 'Instagram photo');
        if ($this->media_type === InstagramMediaType::Stories && $photoCount > 1) {
            throw new InvalidArgumentException('Instagram STORIES take one photo per upload.');
        }
        if ($this->instagram_audio_id !== null) {
            throw new InvalidArgumentException('instagram_audio_id requires UploadVideoData.');
        }
        if ($this->share_mode instanceof InstagramShareMode && $this->share_mode !== InstagramShareMode::Custom) {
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
        $singleVideo = count($photos) === 1 && $this->isVideo(reset($photos));
        if ($type === UploadType::Video || $singleVideo) {
            $payload->field('share_to_feed', $this->share_to_feed)
                ->field('cover_url', $this->cover_url)
                ->field('audio_name', $this->audio_name)
                ->field('thumb_offset', $this->thumb_offset);
        }
        if ($type === UploadType::Video) {
            $payload->field('share_mode', $this->share_mode);
            $payload->field('instagram_audio_id', $this->instagram_audio_id)
                ->field('instagram_audio_volume', $this->instagram_audio_volume)
                ->field('instagram_video_volume', $this->instagram_video_volume);
            if ($this->cover_image !== null) {
                $payload->media('cover_image', $this->cover_image instanceof Media ? $this->cover_image : Media::from($this->cover_image));
            }
        }
        $payload->field('instagram_title', $this->instagram_title);
        $payload->field('instagram_description', $this->instagram_description)
            ->json('instagram_poll', $this->instagram_poll)
            ->field('instagram_poll_extended', $this->instagram_poll_extended)
            ->field('instagram_comment_prompt', $this->instagram_comment_prompt)
            ->field('instagram_paid_partnership', $this->instagram_paid_partnership)
            ->json('instagram_sponsor_ids', $this->instagram_sponsor_ids);
        $payload->field('instagram_first_comment', $this->instagram_first_comment);

        if ($type === UploadType::Photos && ! $singleVideo) {
            $payload->json('instagram_alt_text', $this->instagram_alt_text);
        }
    }

    private function isVideo(mixed $item): bool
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
