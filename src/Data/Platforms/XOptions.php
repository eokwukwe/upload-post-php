<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Platforms;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\UploadType;
use Softgeng\UploadPost\Enums\XReplySettings;
use Softgeng\UploadPost\Enums\XVideoCta;
use Softgeng\UploadPost\Support\Media;
use Softgeng\UploadPost\Support\MultipartPayload;

final readonly class XOptions
{
    use InteractsWithData;

    /**
     * @param  list<string>  $tagged_user_ids
     * @param  list<string>  $exclude_reply_user_ids
     * @param  list<string>  $poll_options
     * @param  list<string>  $x_alt_text
     */
    public function __construct(
        public ?XReplySettings $reply_settings = null,
        public ?bool $nullcast = null,
        public ?string $quote_tweet_id = null,
        public ?string $geo_place_id = null,
        public ?bool $for_super_followers_only = null,
        public ?string $community_id = null,
        public ?bool $share_with_followers = null,
        public ?string $direct_message_deep_link = null,
        public ?bool $x_long_text_as_post = null,
        public array $tagged_user_ids = [],
        public ?string $reply_to_id = null,
        public array $exclude_reply_user_ids = [],
        public ?string $x_thread_image_layout = null,
        public ?string $card_uri = null,
        public array $poll_options = [],
        public int|string|null $poll_duration = null,
        public ?XReplySettings $poll_reply_settings = null,
        public ?bool $made_with_ai = null,
        public string|array|null $x_alt_text = null,
        public ?string $x_subtitles = null,
        public ?string $x_subtitles_url = null,
        public ?string $x_subtitles_language = null,
        public ?string $x_subtitles_name = null,
        public ?bool $x_paid_partnership = null,
        public ?string $x_article_title = null,
        public ?string $x_article_body = null,
        public ?string $x_article_content_state = null,
        public ?bool $x_article_draft = null,
        public string|object|int|null $x_article_cover_media = null,
        public ?string $x_title = null,
        public ?string $x_first_comment = null,
        public ?string $x_clip_post_id = null,
        public ?int $x_clip_start_seconds = null,
        public ?int $x_clip_end_seconds = null,
        public ?string $x_video_title = null,
        public ?string $x_video_description = null,
        public ?XVideoCta $x_video_cta = null,
        public ?string $x_video_cta_url = null,
        public ?string $x_video_cta_app_store_id = null,
        public ?string $x_video_cta_ipad_app_store_id = null,
        public ?string $x_video_cta_play_store_id = null,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);
        foreach (['x_clip_post_id', 'x_video_title', 'x_video_description', 'x_video_cta_url', 'x_video_cta_app_store_id', 'x_video_cta_ipad_app_store_id', 'x_video_cta_play_store_id'] as $field) {
            if (isset($data[$field]) && ! is_string($data[$field]) && ! is_int($data[$field])) {
                throw new InvalidArgumentException("Invalid {$field}.");
            }
        }

        return new self(
            reply_settings: self::requestEnum($data['reply_settings'] ?? null, 'reply_settings', XReplySettings::class),
            nullcast: self::requestBool($data['nullcast'] ?? null, 'nullcast'),
            quote_tweet_id: self::requestString($data['quote_tweet_id'] ?? null, 'quote_tweet_id'),
            geo_place_id: self::requestString($data['geo_place_id'] ?? null, 'geo_place_id'),
            for_super_followers_only: self::requestBool($data['for_super_followers_only'] ?? null, 'for_super_followers_only'),
            community_id: self::requestString($data['community_id'] ?? null, 'community_id'),
            share_with_followers: self::requestBool($data['share_with_followers'] ?? null, 'share_with_followers'),
            direct_message_deep_link: self::requestString($data['direct_message_deep_link'] ?? null, 'direct_message_deep_link'),
            x_long_text_as_post: self::requestBool($data['x_long_text_as_post'] ?? null, 'x_long_text_as_post'),
            tagged_user_ids: self::stringListFrom($data['tagged_user_ids'] ?? [], 'tagged_user_ids'),
            reply_to_id: self::requestString($data['reply_to_id'] ?? null, 'reply_to_id'),
            exclude_reply_user_ids: self::stringListFrom($data['exclude_reply_user_ids'] ?? [], 'exclude_reply_user_ids'),
            x_thread_image_layout: self::requestString($data['x_thread_image_layout'] ?? null, 'x_thread_image_layout'),
            card_uri: self::requestString($data['card_uri'] ?? null, 'card_uri'),
            poll_options: self::stringListFrom($data['poll_options'] ?? [], 'poll_options'),
            poll_duration: self::intStringOrNull($data['poll_duration'] ?? null, 'poll_duration'),
            poll_reply_settings: self::requestEnum($data['poll_reply_settings'] ?? null, 'poll_reply_settings', XReplySettings::class),
            made_with_ai: self::requestBool($data['made_with_ai'] ?? null, 'made_with_ai'),
            x_alt_text: self::stringListOrStringOrNull($data['x_alt_text'] ?? null, 'x_alt_text'),
            x_subtitles: self::requestString($data['x_subtitles'] ?? null, 'x_subtitles'),
            x_subtitles_url: self::requestString($data['x_subtitles_url'] ?? null, 'x_subtitles_url'),
            x_subtitles_language: self::requestString($data['x_subtitles_language'] ?? null, 'x_subtitles_language'),
            x_subtitles_name: self::requestString($data['x_subtitles_name'] ?? null, 'x_subtitles_name'),
            x_paid_partnership: self::requestBool($data['x_paid_partnership'] ?? null, 'x_paid_partnership'),
            x_article_title: self::requestString($data['x_article_title'] ?? null, 'x_article_title'),
            x_article_body: self::requestString($data['x_article_body'] ?? null, 'x_article_body'),
            x_article_content_state: self::requestString($data['x_article_content_state'] ?? null, 'x_article_content_state'),
            x_article_draft: self::requestBool($data['x_article_draft'] ?? null, 'x_article_draft'),
            x_article_cover_media: self::articleCoverMediaOrNull($data['x_article_cover_media'] ?? null),
            x_title: self::requestString($data['x_title'] ?? null, 'x_title'),
            x_first_comment: self::requestString($data['x_first_comment'] ?? null, 'x_first_comment'),
            x_clip_post_id: self::requestString($data['x_clip_post_id'] ?? null, 'x_clip_post_id'),
            x_clip_start_seconds: self::clipSeconds($data['x_clip_start_seconds'] ?? null, 'x_clip_start_seconds'),
            x_clip_end_seconds: self::clipSeconds($data['x_clip_end_seconds'] ?? null, 'x_clip_end_seconds'),
            x_video_title: self::requestString($data['x_video_title'] ?? null, 'x_video_title'),
            x_video_description: self::requestString($data['x_video_description'] ?? null, 'x_video_description'),
            x_video_cta: self::requestEnum($data['x_video_cta'] ?? null, 'x_video_cta', XVideoCta::class),
            x_video_cta_url: self::requestString($data['x_video_cta_url'] ?? null, 'x_video_cta_url'),
            x_video_cta_app_store_id: self::requestString($data['x_video_cta_app_store_id'] ?? null, 'x_video_cta_app_store_id'),
            x_video_cta_ipad_app_store_id: self::requestString($data['x_video_cta_ipad_app_store_id'] ?? null, 'x_video_cta_ipad_app_store_id'),
            x_video_cta_play_store_id: self::requestString($data['x_video_cta_play_store_id'] ?? null, 'x_video_cta_play_store_id'),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'reply_settings' => self::enumValue($this->reply_settings),
            'nullcast' => $this->nullcast,
            'quote_tweet_id' => $this->quote_tweet_id,
            'geo_place_id' => $this->geo_place_id,
            'for_super_followers_only' => $this->for_super_followers_only,
            'community_id' => $this->community_id,
            'share_with_followers' => $this->share_with_followers,
            'direct_message_deep_link' => $this->direct_message_deep_link,
            'x_long_text_as_post' => $this->x_long_text_as_post,
            'tagged_user_ids' => $this->tagged_user_ids,
            'reply_to_id' => $this->reply_to_id,
            'exclude_reply_user_ids' => $this->exclude_reply_user_ids,
            'x_thread_image_layout' => $this->x_thread_image_layout,
            'card_uri' => $this->card_uri,
            'poll_options' => $this->poll_options,
            'poll_duration' => $this->poll_duration,
            'poll_reply_settings' => self::enumValue($this->poll_reply_settings),
            'made_with_ai' => $this->made_with_ai,
            'x_alt_text' => $this->x_alt_text,
            'x_subtitles' => $this->x_subtitles,
            'x_subtitles_url' => $this->x_subtitles_url,
            'x_subtitles_language' => $this->x_subtitles_language,
            'x_subtitles_name' => $this->x_subtitles_name,
            'x_paid_partnership' => $this->x_paid_partnership,
            'x_article_title' => $this->x_article_title,
            'x_article_body' => $this->x_article_body,
            'x_article_content_state' => $this->x_article_content_state,
            'x_article_draft' => $this->x_article_draft,
            'x_article_cover_media' => $this->x_article_cover_media,
            'x_title' => $this->x_title,
            'x_first_comment' => $this->x_first_comment,
            'x_clip_post_id' => $this->x_clip_post_id,
            'x_clip_start_seconds' => $this->x_clip_start_seconds,
            'x_clip_end_seconds' => $this->x_clip_end_seconds,
            'x_video_title' => $this->x_video_title,
            'x_video_description' => $this->x_video_description,
            'x_video_cta' => $this->x_video_cta?->value,
            'x_video_cta_url' => $this->x_video_cta_url,
            'x_video_cta_app_store_id' => $this->x_video_cta_app_store_id,
            'x_video_cta_ipad_app_store_id' => $this->x_video_cta_ipad_app_store_id,
            'x_video_cta_play_store_id' => $this->x_video_cta_play_store_id,
        ]);
    }

    public function validateForMedia(string $type): void
    {
        $this->validate();
        if ($type === 'video') {
            $hasApp = $this->hasText($this->x_video_cta_app_store_id) || $this->hasText($this->x_video_cta_ipad_app_store_id) || $this->hasText($this->x_video_cta_play_store_id);
            if (($this->x_video_cta === XVideoCta::AppInstall) !== $hasApp) {
                throw new InvalidArgumentException('x_video_cta app_install and at least one store id must be used together.');
            }
            $url = $this->x_video_cta_url;
            if (in_array($this->x_video_cta, [XVideoCta::VisitSite, XVideoCta::WatchNow], true)) {
                if (! filter_var($url, FILTER_VALIDATE_URL) || ! str_starts_with(strtolower((string) $url), 'https://')) {
                    throw new InvalidArgumentException('x_video_cta_url must be an HTTPS URL.');
                }
            } elseif ($url !== null) {
                throw new InvalidArgumentException('x_video_cta_url requires visit_site or watch_now.');
            }
        }
        if ($this->hasText($this->quote_tweet_id)) {
            throw new InvalidArgumentException("quote_tweet_id cannot be used with X {$type} uploads.");
        }
    }

    public function validateForText(): void
    {
        $this->validate();
        $start = $this->x_clip_start_seconds;
        $end = $this->x_clip_end_seconds;
        if ($this->x_clip_post_id !== null || $start !== null || $end !== null) {
            if (! ctype_digit($this->x_clip_post_id ?? '')) {
                throw new InvalidArgumentException('A numeric x_clip_post_id is required.');
            }
            if ($start === null || $start < 0 || $end === null || $end - $start < 5 || $end - $start > 60) {
                throw new InvalidArgumentException('x_clip_start_seconds and x_clip_end_seconds must specify a 5–60 second clip.');
            }
        }
        $hasArticleTitle = $this->hasText($this->x_article_title);
        $hasArticleFields = $this->x_article_body !== null
            || $this->x_article_content_state !== null
            || $this->x_article_draft !== null
            || $this->x_article_cover_media !== null;

        if (! $hasArticleTitle && $hasArticleFields) {
            throw new InvalidArgumentException('x_article_body, x_article_content_state, x_article_draft, and x_article_cover_media require x_article_title.');
        }

        if ($hasArticleTitle) {
            if (mb_strlen(trim((string) $this->x_article_title)) > 100) {
                throw new InvalidArgumentException('x_article_title must be 100 characters or fewer.');
            }

            $articleConflicts = array_filter([
                'poll_options' => $this->poll_options !== [],
                'quote_tweet_id' => $this->hasText($this->quote_tweet_id),
                'reply_to_id' => $this->hasText($this->reply_to_id),
                'card_uri' => $this->hasText($this->card_uri),
                'direct_message_deep_link' => $this->hasText($this->direct_message_deep_link),
            ]);

            if ($articleConflicts !== []) {
                throw new InvalidArgumentException('x_article_title cannot be combined with poll_options, quote_tweet_id, reply_to_id, card_uri, or direct_message_deep_link.');
            }
        }

        $exclusiveOptions = array_filter([
            'quote_tweet_id' => $this->hasText($this->quote_tweet_id),
            'card_uri' => $this->hasText($this->card_uri),
            'direct_message_deep_link' => $this->hasText($this->direct_message_deep_link),
            'poll_options' => $this->poll_options !== [],
        ]);

        if (count($exclusiveOptions) > 1) {
            throw new InvalidArgumentException('quote_tweet_id, card_uri, direct_message_deep_link, and poll_options are mutually exclusive for X text uploads.');
        }

        if (
            $this->poll_options !== [] &&
            (count($this->poll_options) < 2 || count($this->poll_options) > 4)
        ) {
            throw new InvalidArgumentException('poll_options must contain between 2 and 4 options.');
        }

        foreach ($this->poll_options as $option) {
            if (mb_strlen($option) > 25) {
                throw new InvalidArgumentException('Each X poll option must be 25 characters or fewer.');
            }
        }

        if ($this->poll_duration !== null) {
            $duration = filter_var($this->poll_duration, FILTER_VALIDATE_INT);

            if ($duration === false || $duration < 5 || $duration > 10080) {
                throw new InvalidArgumentException('poll_duration must be between 5 and 10080 minutes.');
            }
        }

        if ($this->poll_reply_settings instanceof XReplySettings && $this->poll_options === []) {
            throw new InvalidArgumentException('poll_reply_settings requires poll_options.');
        }
    }

    public function addTo(MultipartPayload $payload, UploadType $type): void
    {
        if ($type === UploadType::Document) {
            return;
        }
        $reply = self::enumValue($this->reply_settings);

        if ($reply === 'everyone') {
            $reply = null;
        }

        $payload->field('reply_settings', $reply)
            ->field('nullcast', $this->nullcast)
            ->field('geo_place_id', $this->geo_place_id)
            ->field('for_super_followers_only', $this->for_super_followers_only)
            ->field('community_id', $this->community_id)
            ->field('share_with_followers', $this->share_with_followers)
            ->field('direct_message_deep_link', $this->direct_message_deep_link)
            ->field('x_long_text_as_post', $this->x_long_text_as_post)
            ->field('reply_to_id', $this->reply_to_id)
            ->field('exclude_reply_user_ids[]', $this->exclude_reply_user_ids);

        if ($type === UploadType::Text) {
            $payload->field('x_clip_post_id', $this->x_clip_post_id);
            $payload->field('x_clip_start_seconds', $this->x_clip_start_seconds);
            $payload->field('x_clip_end_seconds', $this->x_clip_end_seconds);
            $payload->field('quote_tweet_id', $this->quote_tweet_id)
                ->field('card_uri', $this->card_uri)
                ->field('poll_options[]', $this->poll_options)
                ->field('poll_duration', $this->poll_duration)
                ->field('poll_reply_settings', $this->poll_reply_settings);
        } else {
            $payload->field('tagged_user_ids[]', $this->tagged_user_ids);
            $payload->field('made_with_ai', $this->made_with_ai);
            $payload->json('x_alt_text', $this->x_alt_text);

            if ($type === UploadType::Photos) {
                $payload->field('x_thread_image_layout', $this->x_thread_image_layout);
            }
        }
        $payload->field('x_title', $this->x_title);
        $payload->field('x_first_comment', $this->x_first_comment);
        $payload->field('x_paid_partnership', $this->x_paid_partnership);

        if ($type === UploadType::Video) {
            $payload->field('x_video_title', $this->x_video_title);
            $payload->field('x_video_description', $this->x_video_description);
            $payload->field('x_video_cta', $this->x_video_cta);
            $payload->field('x_video_cta_url', $this->x_video_cta_url);
            $payload->field('x_video_cta_app_store_id', $this->x_video_cta_app_store_id);
            $payload->field('x_video_cta_ipad_app_store_id', $this->x_video_cta_ipad_app_store_id);
            $payload->field('x_video_cta_play_store_id', $this->x_video_cta_play_store_id);
            $payload->field('x_subtitles', $this->x_subtitles);
            $payload->field('x_subtitles_url', $this->x_subtitles_url);
            $payload->field('x_subtitles_language', $this->x_subtitles_language);
            $payload->field('x_subtitles_name', $this->x_subtitles_name);
        }

        if ($type === UploadType::Text) {
            $payload->field('x_article_title', $this->x_article_title);
            $payload->field('x_article_body', $this->x_article_body);
            $payload->field('x_article_content_state', $this->x_article_content_state);
            $payload->field('x_article_draft', $this->x_article_draft);
            $cover = $this->x_article_cover_media;
            if ($cover !== null && ! is_int($cover) && (! is_string($cover) || ! ctype_digit($cover))) {
                $payload->media('x_article_cover_media', $cover instanceof Media ? $cover : Media::from($cover));
            } else {
                $payload->field('x_article_cover_media', $cover);
            }
        }
    }

    private static function clipSeconds(mixed $value, string $field): ?int
    {
        if ($value === null) {
            return null;
        }
        if ((! is_string($value) && ! is_int($value)) || filter_var($value, FILTER_VALIDATE_INT) === false) {
            throw new InvalidArgumentException("{$field} must be an integer.");
        }

        return (int) $value;
    }

    private static function articleCoverMediaOrNull(mixed $value): string|object|int|null
    {
        return is_string($value) || is_object($value) || is_int($value) ? $value : null;
    }

    private function validate(): void
    {
        if ($this->exclude_reply_user_ids !== [] && ! $this->hasText($this->reply_to_id)) {
            throw new InvalidArgumentException('exclude_reply_user_ids requires reply_to_id.');
        }

        if (count($this->tagged_user_ids) > 10) {
            throw new InvalidArgumentException('tagged_user_ids cannot contain more than 10 users.');
        }
    }
}
