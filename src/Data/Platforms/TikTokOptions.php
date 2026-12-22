<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Platforms;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\TikTokPostMode;
use Softgeng\UploadPost\Enums\TikTokPrivacyLevel;
use Softgeng\UploadPost\Enums\UploadType;
use Softgeng\UploadPost\Support\Media;
use Softgeng\UploadPost\Support\MultipartPayload;

final readonly class TikTokOptions
{
    use InteractsWithData;

    public function __construct(
        public ?bool $disable_comment = null,
        public ?bool $brand_content_toggle = null,
        public ?bool $brand_organic_toggle = null,
        public ?TikTokPrivacyLevel $privacy_level = null,
        public ?bool $disable_duet = null,
        public ?bool $disable_stitch = null,
        public int|string|null $cover_timestamp = null,
        public ?bool $is_aigc = null,
        public ?TikTokPostMode $post_mode = null,
        public ?bool $auto_add_music = null,
        public ?int $photo_cover_index = null,
        public ?bool $disable_inbox_fallback = null,
        public string|object|null $tiktok_cover_image = null,
        public ?string $tiktok_cover_image_url = null,
        public ?bool $tiktok_is_ads_only = null,
        public ?string $tiktok_location_id = null,
        public ?string $tiktok_location_name = null,
        public ?string $tiktok_music_id = null,
        public ?int $tiktok_music_start = null,
        public ?int $tiktok_music_end = null,
        public ?int $tiktok_music_volume = null,
        public ?int $tiktok_original_sound_volume = null,
        public ?string $tiktok_tto_invite_link = null,
        public ?string $tiktok_title = null,
        public ?string $tiktok_description = null,
        public ?string $tiktok_first_comment = null,
        public ?bool $disclose_commercial = null,
        public ?bool $your_brand = null,
        public ?bool $branded_content = null,
    ) {
        if ($disclose_commercial && ! $your_brand && ! $branded_content) {
            throw new InvalidArgumentException('disclose_commercial requires your_brand or branded_content.');
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data, ['tiktok_is_ai_generated', 'is_ai_generated', 'tiktok_upload_to_draft', 'upload_to_draft']);
        $isAigc = $data['is_aigc']
            ?? $data['tiktok_is_ai_generated']
            ?? $data['is_ai_generated']
            ?? null;
        $postMode = $data['post_mode'] ?? null;
        $uploadToDraft = self::requestBool($data['tiktok_upload_to_draft'] ?? $data['upload_to_draft'] ?? null, 'tiktok_upload_to_draft');

        if ($postMode === null && $uploadToDraft === true) {
            $postMode = 'MEDIA_UPLOAD';
        }

        return new self(
            disable_comment: self::requestBool($data['disable_comment'] ?? null, 'disable_comment'),
            brand_content_toggle: self::requestBool($data['brand_content_toggle'] ?? null, 'brand_content_toggle'),
            brand_organic_toggle: self::requestBool($data['brand_organic_toggle'] ?? null, 'brand_organic_toggle'),
            privacy_level: self::requestEnum($data['privacy_level'] ?? null, 'privacy_level', TikTokPrivacyLevel::class),
            disable_duet: self::requestBool($data['disable_duet'] ?? null, 'disable_duet'),
            disable_stitch: self::requestBool($data['disable_stitch'] ?? null, 'disable_stitch'),
            cover_timestamp: self::intStringOrNull($data['cover_timestamp'] ?? null),
            is_aigc: self::requestBool($isAigc, 'is_aigc'),
            post_mode: self::requestEnum($postMode, 'post_mode', TikTokPostMode::class),
            auto_add_music: self::requestBool($data['auto_add_music'] ?? null, 'auto_add_music'),
            photo_cover_index: self::intOrNull($data['photo_cover_index'] ?? null),
            disable_inbox_fallback: self::requestBool($data['disable_inbox_fallback'] ?? null, 'disable_inbox_fallback'),
            tiktok_cover_image: self::mediaInputOrNull($data['tiktok_cover_image'] ?? null),
            tiktok_cover_image_url: self::stringOrNull($data['tiktok_cover_image_url'] ?? null),
            tiktok_is_ads_only: self::requestBool($data['tiktok_is_ads_only'] ?? null, 'tiktok_is_ads_only'),
            tiktok_location_id: self::stringOrNull($data['tiktok_location_id'] ?? null),
            tiktok_location_name: self::stringOrNull($data['tiktok_location_name'] ?? null),
            tiktok_music_id: self::stringOrNull($data['tiktok_music_id'] ?? null),
            tiktok_music_start: self::intOrNull($data['tiktok_music_start'] ?? null),
            tiktok_music_end: self::intOrNull($data['tiktok_music_end'] ?? null),
            tiktok_music_volume: self::intOrNull($data['tiktok_music_volume'] ?? null),
            tiktok_original_sound_volume: self::intOrNull($data['tiktok_original_sound_volume'] ?? null),
            tiktok_tto_invite_link: self::stringOrNull($data['tiktok_tto_invite_link'] ?? null),
            tiktok_title: self::stringOrNull($data['tiktok_title'] ?? null),
            tiktok_description: self::stringOrNull($data['tiktok_description'] ?? null),
            tiktok_first_comment: self::stringOrNull($data['tiktok_first_comment'] ?? null),
            disclose_commercial: self::requestBool($data['disclose_commercial'] ?? null, 'disclose_commercial'),
            your_brand: self::requestBool($data['your_brand'] ?? null, 'your_brand'),
            branded_content: self::requestBool($data['branded_content'] ?? null, 'branded_content'),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'disclose_commercial' => $this->disclose_commercial,
            'your_brand' => $this->your_brand,
            'branded_content' => $this->branded_content,
            'disable_comment' => $this->disable_comment,
            'brand_content_toggle' => $this->brand_content_toggle,
            'brand_organic_toggle' => $this->brand_organic_toggle,
            'privacy_level' => self::enumValue($this->privacy_level),
            'disable_duet' => $this->disable_duet,
            'disable_stitch' => $this->disable_stitch,
            'cover_timestamp' => $this->cover_timestamp,
            'is_aigc' => $this->is_aigc,
            'post_mode' => self::enumValue($this->post_mode),
            'auto_add_music' => $this->auto_add_music,
            'photo_cover_index' => $this->photo_cover_index,
            'disable_inbox_fallback' => $this->disable_inbox_fallback,
            'tiktok_cover_image' => $this->tiktok_cover_image,
            'tiktok_cover_image_url' => $this->tiktok_cover_image_url,
            'tiktok_is_ads_only' => $this->tiktok_is_ads_only,
            'tiktok_location_id' => $this->tiktok_location_id,
            'tiktok_location_name' => $this->tiktok_location_name,
            'tiktok_music_id' => $this->tiktok_music_id,
            'tiktok_music_start' => $this->tiktok_music_start,
            'tiktok_music_end' => $this->tiktok_music_end,
            'tiktok_music_volume' => $this->tiktok_music_volume,
            'tiktok_original_sound_volume' => $this->tiktok_original_sound_volume,
            'tiktok_tto_invite_link' => $this->tiktok_tto_invite_link,
            'tiktok_title' => $this->tiktok_title,
            'tiktok_description' => $this->tiktok_description,
            'tiktok_first_comment' => $this->tiktok_first_comment,
        ]);
    }

    public function validateForVideo(): void
    {
        $this->validateLocation();
        if ($this->hasText($this->tiktok_tto_invite_link) && ! $this->brand_content_toggle && (! $this->disclose_commercial || ! $this->branded_content)) {
            throw new InvalidArgumentException('tiktok_tto_invite_link requires branded content.');
        }
        if (self::mediaIsUrl($this->tiktok_cover_image)) {
            throw new InvalidArgumentException('URLs must use tiktok_cover_image_url instead of tiktok_cover_image.');
        }
    }

    public function validateLocation(): void
    {
        if ($this->hasText($this->tiktok_location_id) && ! $this->hasText($this->tiktok_location_name)) {
            throw new InvalidArgumentException('tiktok_location_name is required when tiktok_location_id is set.');
        }
    }

    public function addTo(MultipartPayload $payload, UploadType $type): void
    {
        $payload->field('disable_comment', $this->disable_comment)
            ->field('disclose_commercial', $this->disclose_commercial)
            ->field('your_brand', $this->your_brand)
            ->field('branded_content', $this->branded_content)
            ->field('brand_content_toggle', $this->brand_content_toggle)
            ->field('brand_organic_toggle', $this->brand_organic_toggle)
            ->field('privacy_level', $this->privacy_level)
            ->field('post_mode', $this->post_mode)
            ->field('is_aigc', $this->is_aigc);

        if ($type === UploadType::Video) {
            $payload->field('disable_duet', $this->disable_duet)
                ->field('disable_stitch', $this->disable_stitch)
                ->field('cover_timestamp', $this->cover_timestamp);
        } else {
            $payload->field('auto_add_music', $this->auto_add_music)
                ->field('photo_cover_index', $this->photo_cover_index);
        }
        $payload->field('tiktok_title', $this->tiktok_title);
        $payload->field('tiktok_first_comment', $this->tiktok_first_comment);
        $payload->field('disable_inbox_fallback', $this->disable_inbox_fallback);
        $payload->field('tiktok_location_id', $this->tiktok_location_id);
        $payload->field('tiktok_location_name', $this->tiktok_location_name);
        $payload->field('tiktok_music_id', $this->tiktok_music_id);

        if ($type === UploadType::Video) {
            if ($this->tiktok_cover_image !== null) {
                $payload->media('tiktok_cover_image', $this->tiktok_cover_image instanceof Media ? $this->tiktok_cover_image : Media::from($this->tiktok_cover_image));
            }
            $payload->field('tiktok_cover_image_url', $this->tiktok_cover_image_url);
            $payload->field('tiktok_is_ads_only', $this->tiktok_is_ads_only);
            $payload->field('tiktok_music_start', $this->tiktok_music_start);
            $payload->field('tiktok_music_end', $this->tiktok_music_end);
            $payload->field('tiktok_music_volume', $this->tiktok_music_volume);
            $payload->field('tiktok_original_sound_volume', $this->tiktok_original_sound_volume);
            $payload->field('tiktok_tto_invite_link', $this->tiktok_tto_invite_link);
        }

        if ($type === UploadType::Photos) {
            $payload->field('tiktok_description', $this->tiktok_description);
        }
    }
}
