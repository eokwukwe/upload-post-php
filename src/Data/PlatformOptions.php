<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Data\Platforms\FacebookOptions;
use Softgeng\UploadPost\Data\Platforms\InstagramOptions;
use Softgeng\UploadPost\Data\Platforms\LinkedInOptions;
use Softgeng\UploadPost\Data\Platforms\TelegramOptions;
use Softgeng\UploadPost\Data\Platforms\ThreadsOptions;
use Softgeng\UploadPost\Data\Platforms\TikTokOptions;
use Softgeng\UploadPost\Data\Platforms\XOptions;
use Softgeng\UploadPost\Data\Platforms\YouTubeOptions;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Support\Media;
use Softgeng\UploadPost\Support\MultipartPayload;

final readonly class PlatformOptions
{
    use InteractsWithData;

    public function __construct(
        public ?TikTokOptions $tiktok = null,
        public ?InstagramOptions $instagram = null,
        public ?YouTubeOptions $youtube = null,
        public ?LinkedInOptions $linkedin = null,
        public ?FacebookOptions $facebook = null,
        public ?XOptions $x = null,
        public ?ThreadsOptions $threads = null,
        public ?TelegramOptions $telegram = null,
    ) {}

    public static function empty(): self
    {
        return new self;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);

        return new self(
            tiktok: self::readOptions($data, 'tiktok', TikTokOptions::fromArray(...)),
            instagram: self::readOptions($data, 'instagram', InstagramOptions::fromArray(...)),
            youtube: self::readOptions($data, 'youtube', YouTubeOptions::fromArray(...)),
            linkedin: self::readOptions($data, 'linkedin', LinkedInOptions::fromArray(...)),
            facebook: self::readOptions($data, 'facebook', FacebookOptions::fromArray(...)),
            x: self::readOptions($data, 'x', XOptions::fromArray(...)),
            threads: self::readOptions($data, 'threads', ThreadsOptions::fromArray(...)),
            telegram: self::readOptions($data, 'telegram', TelegramOptions::fromArray(...)),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $groups = [];
        foreach (get_object_vars($this) as $key => $options) {
            if ($options !== null) {
                $groups[$key] = $options->toArray();
            }
        }

        return $groups;
    }

    /** @param list<Platform|string> $platforms */
    public function validateDestinations(array $platforms): void
    {
        $selected = self::platformsToValues($platforms);
        foreach (get_object_vars($this) as $key => $options) {
            if ($options !== null && ! in_array($key, $selected, true)) {
                throw new InvalidArgumentException("Options supplied for unselected platform: {$key}.");
            }
        }
    }

    /**
     * @param  list<Platform|string>  $platforms
     */
    public function validateForVideo(array $platforms): void
    {
        $tiktok = $this->tiktok ?? new TikTokOptions;
        $instagram = $this->instagram ?? new InstagramOptions;
        $youtube = $this->youtube ?? new YouTubeOptions;
        $linkedin = $this->linkedin ?? new LinkedInOptions;
        $facebook = $this->facebook ?? new FacebookOptions;
        $x = $this->x ?? new XOptions;

        $this->validateShared($platforms);

        if ($this->hasPlatform($platforms, Platform::X) && $this->hasText($x->quote_tweet_id)) {
            throw new InvalidArgumentException('quote_tweet_id cannot be used with X video uploads.');
        }

        if (
            $this->hasPlatform($platforms, Platform::YouTube) &&
            ($this->hasText($youtube->allowedCountries) && $this->hasText($youtube->blockedCountries))
        ) {
            throw new InvalidArgumentException('allowedCountries and blockedCountries cannot be used together.');
        }

        if ($this->hasPlatform($platforms, Platform::Instagram)) {
            $this->validateMediaType($instagram->media_type, ['REELS', 'STORIES'], 'Instagram video');

            if (self::mediaIsUrl($instagram->cover_image)) {
                throw new InvalidArgumentException('URLs must use cover_url instead of cover_image for Instagram video uploads.');
            }
        }

        if ($this->hasPlatform($platforms, Platform::TikTok) && self::mediaIsUrl($tiktok->tiktok_cover_image)) {
            throw new InvalidArgumentException('URLs must use tiktok_cover_image_url instead of tiktok_cover_image.');
        }

        if ($this->hasPlatform($platforms, Platform::LinkedIn) && self::mediaIsUrl($linkedin->linkedin_subtitles)) {
            throw new InvalidArgumentException('URLs must use linkedin_subtitles_url instead of linkedin_subtitles.');
        }

        if ($this->hasPlatform($platforms, Platform::Facebook)) {
            $this->validateMediaType($facebook->facebook_media_type, ['REELS', 'STORIES', 'VIDEO'], 'Facebook video');
        }
    }

    /**
     * @param  list<Platform|string>  $platforms
     */
    public function validateForPhotos(array $platforms): void
    {
        $instagram = $this->instagram ?? new InstagramOptions;
        $facebook = $this->facebook ?? new FacebookOptions;
        $x = $this->x ?? new XOptions;

        $this->validateShared($platforms);

        if ($this->hasPlatform($platforms, Platform::X) && $this->hasText($x->quote_tweet_id)) {
            throw new InvalidArgumentException('quote_tweet_id cannot be used with X photo uploads.');
        }

        if ($this->hasPlatform($platforms, Platform::Instagram)) {
            $this->validateMediaType($instagram->media_type, ['IMAGE', 'STORIES'], 'Instagram photo');
        }

        if ($this->hasPlatform($platforms, Platform::Facebook)) {
            $this->validateMediaType($facebook->facebook_media_type, ['POSTS', 'STORIES'], 'Facebook photo');
        }

    }

    /**
     * @param  list<Platform|string>  $platforms
     */
    public function validateForText(array $platforms, ?string $link_url = null): void
    {
        $x = $this->x ?? new XOptions;

        $this->validateShared($platforms);

        if ($this->hasPlatform($platforms, Platform::X)) {
            $hasArticleTitle = $this->hasText($x->x_article_title);
            $hasArticleFields = $x->x_article_body !== null
                || $x->x_article_content_state !== null
                || $x->x_article_draft !== null
                || $x->x_article_cover_media !== null;

            if (! $hasArticleTitle && $hasArticleFields) {
                throw new InvalidArgumentException('x_article_body, x_article_content_state, x_article_draft, and x_article_cover_media require x_article_title.');
            }

            if ($hasArticleTitle) {
                if (mb_strlen(trim((string) $x->x_article_title)) > 100) {
                    throw new InvalidArgumentException('x_article_title must be 100 characters or fewer.');
                }

                $articleConflicts = array_filter([
                    'poll_options' => $x->poll_options !== [],
                    'quote_tweet_id' => $this->hasText($x->quote_tweet_id),
                    'reply_to_id' => $this->hasText($x->reply_to_id),
                    'card_uri' => $this->hasText($x->card_uri),
                    'direct_message_deep_link' => $this->hasText($x->direct_message_deep_link),
                ]);

                if ($articleConflicts !== []) {
                    throw new InvalidArgumentException('x_article_title cannot be combined with poll_options, quote_tweet_id, reply_to_id, card_uri, or direct_message_deep_link.');
                }
            }

            $exclusiveOptions = array_filter([
                'quote_tweet_id' => $this->hasText($x->quote_tweet_id),
                'card_uri' => $this->hasText($x->card_uri),
                'direct_message_deep_link' => $this->hasText($x->direct_message_deep_link),
                'poll_options' => $x->poll_options !== [],
            ]);

            if (count($exclusiveOptions) > 1) {
                throw new InvalidArgumentException('quote_tweet_id, card_uri, direct_message_deep_link, and poll_options are mutually exclusive for X text uploads.');
            }

            if (
                $x->poll_options !== [] &&
                (count($x->poll_options) < 2 || count($x->poll_options) > 4)
            ) {
                throw new InvalidArgumentException('poll_options must contain between 2 and 4 options.');
            }

            foreach ($x->poll_options as $option) {
                if (mb_strlen($option) > 25) {
                    throw new InvalidArgumentException('Each X poll option must be 25 characters or fewer.');
                }
            }

            if ($x->poll_duration !== null) {
                $duration = filter_var($x->poll_duration, FILTER_VALIDATE_INT);

                if ($duration === false || $duration < 5 || $duration > 10080) {
                    throw new InvalidArgumentException('poll_duration must be between 5 and 10080 minutes.');
                }
            }

            if ($x->poll_reply_settings !== null && $x->poll_options === []) {
                throw new InvalidArgumentException('poll_reply_settings requires poll_options.');
            }
        }

        if ($this->hasPlatform($platforms, Platform::LinkedIn)) {
            $this->validateLinkedInPoll($link_url);
        }

        if ($this->hasPlatform($platforms, Platform::Facebook)) {
            $this->validateFacebookCallToAction($link_url);
        }

        if ($this->hasPlatform($platforms, Platform::Threads)) {
            $this->validateThreadsTextOptions();
        }
    }

    /**
     * @param  list<Platform|string>  $platforms
     */
    public function addForVideo(MultipartPayload $payload, array $platforms): MultipartPayload
    {
        if ($this->hasPlatform($platforms, Platform::TikTok)) {
            $this->addTikTok($payload, true);
        }
        if ($this->hasPlatform($platforms, Platform::Instagram)) {
            $this->addInstagram($payload, true);
        }
        if ($this->hasPlatform($platforms, Platform::YouTube)) {
            $this->addYouTube($payload);
        }
        if ($this->hasPlatform($platforms, Platform::LinkedIn)) {
            $this->addLinkedIn($payload, false);
        }
        if ($this->hasPlatform($platforms, Platform::Facebook)) {
            $this->addFacebook($payload, true, false);
        }
        if ($this->hasPlatform($platforms, Platform::X)) {
            $this->addX($payload, is_text: false, is_photo: false);
        }
        if ($this->hasPlatform($platforms, Platform::Threads)) {
            $this->addThreads($payload, is_text: false, is_photo: false);
        }

        $this->addScopedOptions($payload, $platforms, 'video');

        return $payload;
    }

    /**
     * @param  list<Platform|string>  $platforms
     */
    public function addForPhotos(MultipartPayload $payload, array $platforms): MultipartPayload
    {
        if ($this->hasPlatform($platforms, Platform::TikTok)) {
            $this->addTikTok($payload, false);
        }
        if ($this->hasPlatform($platforms, Platform::Instagram)) {
            $this->addInstagram($payload, false);
        }
        if ($this->hasPlatform($platforms, Platform::LinkedIn)) {
            $this->addLinkedIn($payload, false);
        }
        if ($this->hasPlatform($platforms, Platform::Facebook)) {
            $this->addFacebook($payload, false, false);
        }
        if ($this->hasPlatform($platforms, Platform::X)) {
            $this->addX($payload, is_text: false, is_photo: true);
        }
        if ($this->hasPlatform($platforms, Platform::Threads)) {
            $this->addThreads($payload, is_text: false, is_photo: true);
        }

        $this->addScopedOptions($payload, $platforms, 'photos');

        return $payload;
    }

    /**
     * @param  list<Platform|string>  $platforms
     */
    public function addForText(
        MultipartPayload $payload,
        array $platforms,
        ?string $link_url = null
    ): MultipartPayload {
        if ($this->hasPlatform($platforms, Platform::LinkedIn)) {
            $this->addLinkedIn($payload, true, $link_url);
        }
        if ($this->hasPlatform($platforms, Platform::Facebook)) {
            $this->addFacebook($payload, false, true);
        }
        if ($this->hasPlatform($platforms, Platform::X)) {
            $this->addX($payload, is_text: true, is_photo: false);
        }
        if ($this->hasPlatform($platforms, Platform::Threads)) {
            $this->addThreads($payload, is_text: true, is_photo: false);
        }

        $this->addScopedOptions($payload, $platforms, 'text');

        return $payload;
    }

    public function addForDocument(MultipartPayload $payload): MultipartPayload
    {
        $payload->field('linkedin_first_comment', $this->linkedin?->linkedin_first_comment);

        return $this->addLinkedIn($payload, false);
    }

    /**
     * @template T of TikTokOptions|InstagramOptions|YouTubeOptions|LinkedInOptions|FacebookOptions|XOptions|ThreadsOptions|TelegramOptions
     *
     * @param  array<string,mixed>  $data
     * @param  callable(array<string, mixed>): T  $factory
     * @return T|null
     */
    private static function readOptions(array $data, string $key, callable $factory): ?object
    {
        if (! isset($data[$key])) {
            return null;
        }
        $input = $data[$key];
        if (! is_array($input)) {
            throw new InvalidArgumentException("Invalid {$key} options.");
        }

        return $factory($input);
    }

    /**
     * Serializes explicit options only where the API documents support for the
     * selected platform and upload type.
     *
     * @param  list<Platform|string>  $platforms
     */
    private function addScopedOptions(MultipartPayload $payload, array $platforms, string $uploadType): void
    {
        $values = array_merge(...array_values($this->toArray()));

        foreach ($this->scopedOptionNames($uploadType, $this->platformValues($platforms)) as $field) {
            $value = $values[$field] ?? null;
            if ($value === null) {
                continue;
            }

            if (in_array($field, ['tiktok_cover_image', 'linkedin_subtitles'], true)) {
                $payload->media($field, $value instanceof Media ? $value : Media::from($value));

                continue;
            }

            if ($field === 'x_article_cover_media' && ! is_int($value) && (! is_string($value) || ! ctype_digit($value))) {
                $payload->media($field, $value instanceof Media ? $value : Media::from($value));

                continue;
            }

            if (is_array($value) && $this->isJsonScopedField($field)) {
                $value = json_encode($value, JSON_THROW_ON_ERROR);
            }

            $payload->field($this->isScopedList($field) ? $field.'[]' : $field, $value);
        }
    }

    /** @param  list<string>  $platforms
     * @return list<string>
     */
    private function scopedOptionNames(string $uploadType, array $platforms): array
    {
        $byType = [
            'video' => [
                'tiktok' => ['tiktok_title', 'tiktok_first_comment', 'disable_inbox_fallback', 'tiktok_cover_image', 'tiktok_cover_image_url', 'tiktok_is_ads_only', 'tiktok_location_id', 'tiktok_location_name', 'tiktok_music_id', 'tiktok_music_start', 'tiktok_music_end', 'tiktok_music_volume', 'tiktok_original_sound_volume', 'tiktok_tto_invite_link'],
                'youtube' => ['youtube_title', 'youtube_description', 'youtube_first_comment', 'youtube_notify_subscribers', 'youtube_publish_at'],
                'linkedin' => ['linkedin_title', 'linkedin_description', 'linkedin_first_comment', 'linkedin_disable_reshare', 'linkedin_subtitles', 'linkedin_subtitles_url', 'linkedin_subtitles_text'],
                'facebook' => ['facebook_title', 'facebook_description', 'facebook_first_comment', 'facebook_collaborators', 'facebook_is_ai_generated', 'facebook_unpublished_content_type', 'facebook_no_story', 'facebook_secret'],
                'threads' => ['threads_title', 'threads_first_comment', 'threads_alt_text', 'threads_reply_control', 'threads_reply_to_id', 'threads_quote_post_id'],
                'telegram' => ['telegram_title', 'telegram_parse_mode', 'telegram_has_spoiler', 'telegram_as_document'],
                'x' => ['x_title', 'x_first_comment', 'made_with_ai', 'x_alt_text', 'x_subtitles', 'x_subtitles_url', 'x_subtitles_language', 'x_subtitles_name', 'x_paid_partnership'],
                'instagram' => ['instagram_title', 'instagram_first_comment'],
            ],
            'photos' => [
                'tiktok' => ['tiktok_title', 'tiktok_description', 'tiktok_first_comment', 'disable_inbox_fallback', 'tiktok_location_id', 'tiktok_location_name', 'tiktok_music_id'],
                'instagram' => ['instagram_title', 'instagram_first_comment', 'instagram_alt_text'], 'linkedin' => ['linkedin_title', 'linkedin_description', 'linkedin_first_comment', 'linkedin_disable_reshare', 'linkedin_alt_text'],
                'facebook' => ['facebook_title', 'facebook_description', 'facebook_first_comment', 'facebook_alt_text', 'facebook_place_id', 'facebook_targeting', 'facebook_feed_targeting', 'facebook_no_story', 'facebook_secret'],
                'threads' => ['threads_title', 'threads_first_comment', 'threads_alt_text', 'threads_reply_control', 'threads_reply_to_id', 'threads_quote_post_id'],
                'telegram' => ['telegram_title', 'telegram_parse_mode', 'telegram_has_spoiler', 'telegram_disable_notification', 'telegram_protect_content'],
                'x' => ['x_title', 'x_first_comment', 'made_with_ai', 'x_alt_text', 'x_paid_partnership'],
            ],
            'text' => [
                'linkedin' => ['linkedin_title', 'linkedin_first_comment', 'linkedin_disable_reshare', 'linkedin_link_title', 'linkedin_link_description', 'linkedin_thumbnail_alt_text', 'linkedin_poll_question', 'linkedin_poll_options', 'linkedin_poll_duration'],
                'facebook' => ['facebook_title', 'facebook_first_comment', 'facebook_call_to_action', 'facebook_child_attachments', 'facebook_multi_share_end_card', 'facebook_place_id'],
                'threads' => ['threads_title', 'threads_first_comment', 'threads_reply_control', 'threads_reply_to_id', 'threads_quote_post_id', 'threads_link_attachment', 'threads_poll_options', 'threads_auto_publish_text'],
                'x' => ['x_title', 'x_first_comment', 'x_paid_partnership', 'x_article_title', 'x_article_body', 'x_article_content_state', 'x_article_draft', 'x_article_cover_media'],
                'telegram' => ['telegram_title'],
            ],
        ];

        $fields = [];
        foreach ($byType[$uploadType] ?? [] as $platform => $options) {
            if (in_array($platform, $platforms, true)) {
                array_push($fields, ...$options);
            }
        }

        return $fields;
    }

    /** @param  list<Platform|string>  $platforms
     * @return list<string>
     */
    private function platformValues(array $platforms): array
    {
        return self::platformsToValues($platforms);
    }

    private function isScopedList(string $field): bool
    {
        return in_array($field, [
            'linkedin_poll_options',
            'facebook_collaborators',
            'facebook_alt_text',
            'x_alt_text',
            'threads_alt_text',
            'threads_poll_options',
        ], true);
    }

    private function isJsonScopedField(string $field): bool
    {
        return in_array($field, [
            'instagram_alt_text',
            'facebook_targeting',
            'facebook_feed_targeting',
            'facebook_call_to_action',
            'facebook_child_attachments',
        ], true);
    }

    /**
     * @param  list<Platform|string>  $platforms
     */
    private function validateShared(array $platforms): void
    {
        $this->validateDestinations($platforms);
        $tiktok = $this->tiktok ?? new TikTokOptions;
        $x = $this->x ?? new XOptions;
        $threads = $this->threads ?? new ThreadsOptions;

        if (
            $this->hasPlatform($platforms, Platform::TikTok)
            && $this->hasText($tiktok->tiktok_location_id)
            && ! $this->hasText($tiktok->tiktok_location_name)
        ) {
            throw new InvalidArgumentException('tiktok_location_name is required when tiktok_location_id is set.');
        }

        if ($this->hasPlatform($platforms, Platform::X)) {
            if ($x->exclude_reply_user_ids !== [] && ! $this->hasText($x->reply_to_id)) {
                throw new InvalidArgumentException('exclude_reply_user_ids requires reply_to_id.');
            }

            if (count($x->tagged_user_ids) > 10) {
                throw new InvalidArgumentException('tagged_user_ids cannot contain more than 10 users.');
            }
        }

        if ($this->hasPlatform($platforms, Platform::Threads) && $this->hasText($threads->threads_topic_tag)) {
            $topicTag = trim((string) $threads->threads_topic_tag);

            if (mb_strlen($topicTag) > 50 || str_contains($topicTag, '.') || str_contains($topicTag, '&')) {
                throw new InvalidArgumentException('threads_topic_tag must be 50 characters or fewer and cannot contain periods or ampersands.');
            }
        }

        if ($this->hasPlatform($platforms, Platform::Threads)
            && $this->hasText($threads->threads_reply_control)
            && ! in_array(trim((string) $threads->threads_reply_control), [
                'everyone',
                'accounts_you_follow',
                'mentioned_only',
                'parent_post_author_only',
                'followers_only',
                'followers',
            ], true)) {
            throw new InvalidArgumentException('Invalid threads_reply_control value.');
        }
    }

    private function validateThreadsTextOptions(): void
    {
        $threads = $this->threads ?? new ThreadsOptions;

        if ($threads->threads_poll_options !== []) {
            $count = count($threads->threads_poll_options);

            if ($count < 2 || $count > 4) {
                throw new InvalidArgumentException('threads_poll_options must contain between 2 and 4 options.');
            }

            foreach ($threads->threads_poll_options as $option) {
                $length = mb_strlen(trim($option));

                if ($length < 1 || $length > 25) {
                    throw new InvalidArgumentException('Each Threads poll option must be between 1 and 25 characters.');
                }
            }
        }

        if ($this->hasText($threads->threads_link_attachment)
            && preg_match('/^https?:\/\//i', trim((string) $threads->threads_link_attachment)) !== 1) {
            throw new InvalidArgumentException('threads_link_attachment must be an HTTP(S) URL.');
        }
    }

    /**
     * @param  list<string>  $allowed
     */
    private function validateMediaType(mixed $value, array $allowed, string $upload): void
    {
        $value = self::enumValue($value);
        if ($value !== null && ! in_array($value, $allowed, true)) {
            throw new InvalidArgumentException("Invalid media type for {$upload} uploads.");
        }
    }

    private function hasText(?string $value): bool
    {
        return $value !== null && trim($value) !== '';
    }

    private function validateLinkedInPoll(?string $link_url): void
    {
        $linkedin = $this->linkedin ?? new LinkedInOptions;

        $duration = self::enumValue($linkedin->linkedin_poll_duration);

        if ($duration !== null) {
            $durationValue = is_string($duration) ? strtoupper(trim($duration)) : (string) $duration;

            if (! in_array($durationValue, ['ONE_DAY', 'THREE_DAYS', 'SEVEN_DAYS', 'FOURTEEN_DAYS', '1', '3', '7', '14'], true)) {
                throw new InvalidArgumentException('linkedin_poll_duration must be one of ONE_DAY, THREE_DAYS, SEVEN_DAYS, FOURTEEN_DAYS, 1, 3, 7, or 14.');
            }
        }

        $hasQuestion = $this->hasText($linkedin->linkedin_poll_question);
        $hasOptions = $linkedin->linkedin_poll_options !== [];

        if (! $hasQuestion && ! $hasOptions) {
            return;
        }

        if (! $hasQuestion) {
            throw new InvalidArgumentException('linkedin_poll_question is required when linkedin_poll_options is set.');
        }

        if (! $hasOptions) {
            throw new InvalidArgumentException('linkedin_poll_options is required when linkedin_poll_question is set.');
        }

        if (mb_strlen(trim((string) $linkedin->linkedin_poll_question)) > 140) {
            throw new InvalidArgumentException('linkedin_poll_question must be 140 characters or fewer.');
        }

        if (count($linkedin->linkedin_poll_options) < 2 || count($linkedin->linkedin_poll_options) > 4) {
            throw new InvalidArgumentException('linkedin_poll_options must contain between 2 and 4 options.');
        }

        foreach ($linkedin->linkedin_poll_options as $option) {
            if (mb_strlen($option) > 30) {
                throw new InvalidArgumentException('Each LinkedIn poll option must be 30 characters or fewer.');
            }
        }

        if ($this->hasText($linkedin->linkedin_link_url) || $this->hasText($link_url)) {
            throw new InvalidArgumentException('LinkedIn polls cannot be combined with link previews.');
        }
    }

    private function validateFacebookCallToAction(?string $link_url): void
    {
        $facebook = $this->facebook ?? new FacebookOptions;

        $hasCallToAction = is_array($facebook->facebook_call_to_action)
            ? $facebook->facebook_call_to_action !== []
            : $this->hasText($facebook->facebook_call_to_action);

        if (
            $hasCallToAction
            && ! $this->hasText($facebook->facebook_link_url)
            && ! $this->hasText($link_url)
        ) {
            throw new InvalidArgumentException('facebook_call_to_action requires facebook_link_url or link_url.');
        }
    }

    private function addTikTok(MultipartPayload $p, bool $is_video): MultipartPayload
    {
        $tiktok = $this->tiktok ?? new TikTokOptions;

        $p->field('disable_comment', $tiktok->disable_comment)
            ->field('brand_content_toggle', $tiktok->brand_content_toggle)
            ->field('brand_organic_toggle', $tiktok->brand_organic_toggle)
            ->field('privacy_level', self::enumValue($tiktok->privacy_level))
            ->field('post_mode', self::enumValue($tiktok->post_mode));

        if ($is_video) {
            $p->field('disable_duet', $tiktok->disable_duet)
                ->field('disable_stitch', $tiktok->disable_stitch)
                ->field('cover_timestamp', $tiktok->cover_timestamp)
                ->field('is_aigc', $tiktok->is_aigc);
        } else {
            $p->field('auto_add_music', $tiktok->auto_add_music)
                ->field('photo_cover_index', $tiktok->photo_cover_index)
                ->field('is_aigc', $tiktok->is_aigc);
        }

        return $p;
    }

    private function addInstagram(MultipartPayload $p, bool $is_video): MultipartPayload
    {
        $instagram = $this->instagram ?? new InstagramOptions;

        $p->field('media_type', self::enumValue($instagram->media_type))
            ->field('collaborators', $instagram->collaborators)
            ->field('user_tags', $instagram->user_tags)
            ->field('location_id', $instagram->location_id);

        if ($is_video) {
            $p->field('share_mode', self::enumValue($instagram->share_mode))
                ->field('share_to_feed', $instagram->share_to_feed)
                ->field('cover_url', $instagram->cover_url)
                ->field('audio_name', $instagram->audio_name)
                ->field('thumb_offset', $instagram->thumb_offset);

            if ($instagram->cover_image !== null) {
                $p->media('cover_image', $instagram->cover_image instanceof Media ? $instagram->cover_image : Media::from($instagram->cover_image));
            }
        }

        return $p;
    }

    private function addYouTube(MultipartPayload $p): MultipartPayload
    {
        $youtube = $this->youtube ?? new YouTubeOptions;

        $p->field('tags[]', $youtube->tags)
            ->field('categoryId', $youtube->categoryId)
            ->field('privacyStatus', self::enumValue($youtube->privacyStatus))
            ->field('embeddable', $youtube->embeddable)
            ->field('license', self::enumValue($youtube->license))
            ->field('publicStatsViewable', $youtube->publicStatsViewable)
            ->field('selfDeclaredMadeForKids', $youtube->selfDeclaredMadeForKids)
            ->field('containsSyntheticMedia', $youtube->containsSyntheticMedia)
            ->field('defaultLanguage', $youtube->defaultLanguage)
            ->field('defaultAudioLanguage', $youtube->defaultAudioLanguage)
            ->field('allowedCountries', $youtube->allowedCountries)
            ->field('blockedCountries', $youtube->blockedCountries)
            ->field('hasPaidProductPlacement', $youtube->hasPaidProductPlacement)
            ->field('recordingDate', $youtube->recordingDate)
            ->field('youtube_playlist_id', $youtube->youtube_playlist_id);

        foreach ($youtube->youtube_subtitles as $idx => $subtitle) {
            $subtitle->addTo($p, (int) $idx);
        }

        return $p;
    }

    private function addLinkedIn(
        MultipartPayload $p,
        bool $is_text,
        ?string $link_url = null
    ): MultipartPayload {
        $linkedin = $this->linkedin ?? new LinkedInOptions;

        $p->field('visibility', self::enumValue($linkedin->visibility));

        $p->field('target_linkedin_page_id', $linkedin->target_linkedin_page_id);

        if ($is_text) {
            $p->field('linkedin_link_url', $linkedin->linkedin_link_url ?? $link_url);
        }

        return $p;
    }

    private function addFacebook(MultipartPayload $p, bool $is_video, bool $is_text): MultipartPayload
    {
        $facebook = $this->facebook ?? new FacebookOptions;

        $p->field('facebook_page_id', $facebook->facebook_page_id);

        if (! $is_text) {
            $p->field('facebook_media_type', self::enumValue($facebook->facebook_media_type));
        }

        if ($is_video) {
            $p->field('video_state', self::enumValue($facebook->video_state));
        }

        if ($is_text) {
            $p->field('facebook_link_url', $facebook->facebook_link_url);
        }

        return $p;
    }

    private function addX(MultipartPayload $p, bool $is_text, bool $is_photo): MultipartPayload
    {
        $x = $this->x ?? new XOptions;

        $reply = self::enumValue($x->reply_settings);

        if ($reply === 'everyone') {
            $reply = null;
        }

        $p->field('reply_settings', $reply)
            ->field('nullcast', $x->nullcast)
            ->field('geo_place_id', $x->geo_place_id)
            ->field('for_super_followers_only', $x->for_super_followers_only)
            ->field('community_id', $x->community_id)
            ->field('share_with_followers', $x->share_with_followers)
            ->field('direct_message_deep_link', $x->direct_message_deep_link)
            ->field('x_long_text_as_post', $x->x_long_text_as_post)
            ->field('reply_to_id', $x->reply_to_id)
            ->field('exclude_reply_user_ids[]', $x->exclude_reply_user_ids);

        if ($is_text) {
            $p->field('quote_tweet_id', $x->quote_tweet_id)
                ->field('card_uri', $x->card_uri)
                ->field('poll_options[]', $x->poll_options)
                ->field('poll_duration', $x->poll_duration)
                ->field('poll_reply_settings', self::enumValue($x->poll_reply_settings));
        } else {
            $p->field('tagged_user_ids[]', $x->tagged_user_ids);

            if ($is_photo) {
                $p->field('x_thread_image_layout', $x->x_thread_image_layout);
            }
        }

        return $p;
    }

    private function addThreads(MultipartPayload $p, bool $is_text, bool $is_photo): MultipartPayload
    {
        $threads = $this->threads ?? new ThreadsOptions;

        if ($is_text) {
            $p->field('threads_long_text_as_post', $threads->threads_long_text_as_post);
        }

        if ($is_photo) {
            $p->field('threads_thread_media_layout', $threads->threads_thread_media_layout);
        }

        return $p->field('threads_topic_tag', $threads->threads_topic_tag);
    }

    /**
     * @param  list<Platform|string>  $platforms
     */
    private function hasPlatform(array $platforms, Platform $platform): bool
    {
        return in_array($platform->value, self::platformsToValues($platforms), true);
    }
}
