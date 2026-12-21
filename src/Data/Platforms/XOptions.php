<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Platforms;

use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\XReplySettings;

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
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);

        return new self(
            reply_settings: self::requestEnum($data['reply_settings'] ?? null, 'reply_settings', XReplySettings::class),
            nullcast: self::requestBool($data['nullcast'] ?? null, 'nullcast'),
            quote_tweet_id: self::stringOrNull($data['quote_tweet_id'] ?? null),
            geo_place_id: self::stringOrNull($data['geo_place_id'] ?? null),
            for_super_followers_only: self::requestBool($data['for_super_followers_only'] ?? null, 'for_super_followers_only'),
            community_id: self::stringOrNull($data['community_id'] ?? null),
            share_with_followers: self::requestBool($data['share_with_followers'] ?? null, 'share_with_followers'),
            direct_message_deep_link: self::stringOrNull($data['direct_message_deep_link'] ?? null),
            x_long_text_as_post: self::requestBool($data['x_long_text_as_post'] ?? null, 'x_long_text_as_post'),
            tagged_user_ids: self::stringListFrom($data['tagged_user_ids'] ?? []),
            reply_to_id: self::stringOrNull($data['reply_to_id'] ?? null),
            exclude_reply_user_ids: self::stringListFrom($data['exclude_reply_user_ids'] ?? []),
            x_thread_image_layout: self::stringOrNull($data['x_thread_image_layout'] ?? null),
            card_uri: self::stringOrNull($data['card_uri'] ?? null),
            poll_options: self::stringListFrom($data['poll_options'] ?? []),
            poll_duration: self::intStringOrNull($data['poll_duration'] ?? null),
            poll_reply_settings: self::requestEnum($data['poll_reply_settings'] ?? null, 'poll_reply_settings', XReplySettings::class),
            made_with_ai: self::requestBool($data['made_with_ai'] ?? null, 'made_with_ai'),
            x_alt_text: self::stringListOrStringOrNull($data['x_alt_text'] ?? null),
            x_subtitles: self::stringOrNull($data['x_subtitles'] ?? null),
            x_subtitles_url: self::stringOrNull($data['x_subtitles_url'] ?? null),
            x_subtitles_language: self::stringOrNull($data['x_subtitles_language'] ?? null),
            x_subtitles_name: self::stringOrNull($data['x_subtitles_name'] ?? null),
            x_paid_partnership: self::requestBool($data['x_paid_partnership'] ?? null, 'x_paid_partnership'),
            x_article_title: self::stringOrNull($data['x_article_title'] ?? null),
            x_article_body: self::stringOrNull($data['x_article_body'] ?? null),
            x_article_content_state: self::stringOrNull($data['x_article_content_state'] ?? null),
            x_article_draft: self::requestBool($data['x_article_draft'] ?? null, 'x_article_draft'),
            x_article_cover_media: self::articleCoverMediaOrNull($data['x_article_cover_media'] ?? null),
            x_title: self::stringOrNull($data['x_title'] ?? null),
            x_first_comment: self::stringOrNull($data['x_first_comment'] ?? null),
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
        ]);
    }

    private static function articleCoverMediaOrNull(mixed $value): string|object|int|null
    {
        return is_string($value) || is_object($value) || is_int($value) ? $value : null;
    }
}
