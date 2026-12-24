<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Platforms;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\UploadType;
use Softgeng\UploadPost\Support\MultipartPayload;

final readonly class ThreadsOptions
{
    use InteractsWithData;

    /** @var list<array{offset:int,length:int}> */
    public array $threads_text_spoilers;

    /**
     * @param  list<string>  $threads_alt_text
     * @param  list<string>  $threads_poll_options
     * @param  array<array-key,mixed>  $threads_text_spoilers
     */
    public function __construct(
        public ?bool $threads_long_text_as_post = null,
        public ?string $threads_thread_media_layout = null,
        public ?string $threads_topic_tag = null,
        public string|array|null $threads_alt_text = null,
        public ?string $threads_reply_control = null,
        public ?string $threads_reply_to_id = null,
        public ?string $threads_quote_post_id = null,
        public ?string $threads_link_attachment = null,
        public array $threads_poll_options = [],
        public ?bool $threads_auto_publish_text = null,
        public ?string $threads_title = null,
        public ?string $threads_first_comment = null,
        public ?string $threads_location_id = null,
        public ?string $threads_allowlisted_country_codes = null,
        public ?bool $threads_share_to_instagram = null,
        public ?bool $threads_share_to_instagram_dark_mode = null,
        public ?bool $threads_enable_reply_approvals = null,
        public ?bool $threads_is_made_with_ai = null,
        public ?bool $threads_spoiler_media = null,
        array $threads_text_spoilers = [],
        public ?string $threads_gif_id = null,
        public ?bool $threads_ghost_post = null,
    ) {
        if (! array_is_list($threads_text_spoilers) || count($threads_text_spoilers) > 10) {
            throw new InvalidArgumentException('threads_text_spoilers must list at most 10 ranges.');
        }
        $ranges = [];
        foreach ($threads_text_spoilers as $range) {
            if (! is_array($range) || count($range) !== 2 || ! is_int($range['offset'] ?? null) || $range['offset'] < 0 || ! is_int($range['length'] ?? null) || $range['length'] < 1) {
                throw new InvalidArgumentException('Invalid threads_text_spoilers range.');
            }
            $ranges[] = ['offset' => $range['offset'], 'length' => $range['length']];
        }
        $this->threads_text_spoilers = $ranges;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);
        foreach (['threads_location_id', 'threads_allowlisted_country_codes', 'threads_gif_id'] as $field) {
            if (isset($data[$field]) && ! is_string($data[$field]) && ! is_int($data[$field])) {
                throw new InvalidArgumentException("Invalid {$field}.");
            }
        }
        $ranges = $data['threads_text_spoilers'] ?? [];
        if (is_string($ranges)) {
            $ranges = json_decode($ranges, true);
        }
        if (! is_array($ranges)) {
            throw new InvalidArgumentException('threads_text_spoilers must be an array.');
        }

        return new self(
            threads_long_text_as_post: self::requestBool($data['threads_long_text_as_post'] ?? null, 'threads_long_text_as_post'),
            threads_thread_media_layout: self::requestString($data['threads_thread_media_layout'] ?? null, 'threads_thread_media_layout'),
            threads_topic_tag: self::requestString($data['threads_topic_tag'] ?? null, 'threads_topic_tag'),
            threads_alt_text: self::stringListOrStringOrNull($data['threads_alt_text'] ?? null, 'threads_alt_text'),
            threads_reply_control: self::requestString($data['threads_reply_control'] ?? null, 'threads_reply_control'),
            threads_reply_to_id: self::requestString($data['threads_reply_to_id'] ?? null, 'threads_reply_to_id'),
            threads_quote_post_id: self::requestString($data['threads_quote_post_id'] ?? null, 'threads_quote_post_id'),
            threads_link_attachment: self::requestString($data['threads_link_attachment'] ?? null, 'threads_link_attachment'),
            threads_poll_options: self::stringListFrom($data['threads_poll_options'] ?? [], 'threads_poll_options'),
            threads_auto_publish_text: self::requestBool($data['threads_auto_publish_text'] ?? null, 'threads_auto_publish_text'),
            threads_title: self::requestString($data['threads_title'] ?? null, 'threads_title'),
            threads_first_comment: self::requestString($data['threads_first_comment'] ?? null, 'threads_first_comment'),
            threads_location_id: isset($data['threads_location_id']) ? (string) $data['threads_location_id'] : null,
            threads_allowlisted_country_codes: isset($data['threads_allowlisted_country_codes']) ? (string) $data['threads_allowlisted_country_codes'] : null,
            threads_share_to_instagram: self::requestBool($data['threads_share_to_instagram'] ?? null, 'threads_share_to_instagram'),
            threads_share_to_instagram_dark_mode: self::requestBool($data['threads_share_to_instagram_dark_mode'] ?? null, 'threads_share_to_instagram_dark_mode'),
            threads_enable_reply_approvals: self::requestBool($data['threads_enable_reply_approvals'] ?? null, 'threads_enable_reply_approvals'),
            threads_is_made_with_ai: self::requestBool($data['threads_is_made_with_ai'] ?? null, 'threads_is_made_with_ai'),
            threads_spoiler_media: self::requestBool($data['threads_spoiler_media'] ?? null, 'threads_spoiler_media'),
            threads_text_spoilers: $ranges,
            threads_gif_id: isset($data['threads_gif_id']) ? (string) $data['threads_gif_id'] : null,
            threads_ghost_post: self::requestBool($data['threads_ghost_post'] ?? null, 'threads_ghost_post'),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues(get_object_vars($this));
    }

    public function validate(): void
    {
        if ($this->threads_location_id !== null && ! ctype_digit($this->threads_location_id)) {
            throw new InvalidArgumentException('threads_location_id must be numeric.');
        }
        if ($this->threads_allowlisted_country_codes !== null && ! preg_match('/^[A-Z]{2}(,[A-Z]{2})*$/D', $this->threads_allowlisted_country_codes)) {
            throw new InvalidArgumentException('threads_allowlisted_country_codes must be comma-separated ISO alpha-2 codes.');
        }
        if ($this->hasText($this->threads_topic_tag)) {
            $topicTag = trim((string) $this->threads_topic_tag);

            if (mb_strlen($topicTag) > 50 || str_contains($topicTag, '.') || str_contains($topicTag, '&')) {
                throw new InvalidArgumentException('threads_topic_tag must be 50 characters or fewer and cannot contain periods or ampersands.');
            }
        }

        if ($this->hasText($this->threads_reply_control)
            && ! in_array(trim((string) $this->threads_reply_control), [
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

    public function validateForText(): void
    {
        if ($this->threads_gif_id !== null && ! preg_match('/^[a-zA-Z0-9_-]{1,64}$/D', $this->threads_gif_id)) {
            throw new InvalidArgumentException('Invalid threads_gif_id.');
        }
        if ($this->threads_ghost_post && ($this->threads_gif_id !== null
            || $this->threads_link_attachment !== null || $this->threads_poll_options !== [] || $this->threads_quote_post_id !== null
            || $this->threads_reply_to_id !== null || $this->threads_topic_tag !== null || $this->threads_reply_control !== null
            || $this->threads_is_made_with_ai || $this->threads_location_id !== null || $this->threads_share_to_instagram
            || $this->threads_share_to_instagram_dark_mode || $this->threads_enable_reply_approvals
            || $this->threads_allowlisted_country_codes !== null || $this->threads_long_text_as_post)) {
            throw new InvalidArgumentException('threads_ghost_post supports only text spoilers.');
        }
        if ($this->threads_poll_options !== []) {
            $count = count($this->threads_poll_options);

            if ($count < 2 || $count > 4) {
                throw new InvalidArgumentException('threads_poll_options must contain between 2 and 4 options.');
            }

            foreach ($this->threads_poll_options as $option) {
                $length = mb_strlen(trim($option));

                if ($length < 1 || $length > 25) {
                    throw new InvalidArgumentException('Each Threads poll option must be between 1 and 25 characters.');
                }
            }
        }

        if ($this->hasText($this->threads_link_attachment)
            && preg_match('/^https?:\/\//i', trim((string) $this->threads_link_attachment)) !== 1) {
            throw new InvalidArgumentException('threads_link_attachment must be an HTTP(S) URL.');
        }
    }

    public function addTo(MultipartPayload $payload, UploadType $type): void
    {
        if ($type === UploadType::Document) {
            return;
        }
        $payload->field('threads_location_id', $this->threads_location_id);
        $payload->field('threads_allowlisted_country_codes', $this->threads_allowlisted_country_codes);
        $payload->field('threads_share_to_instagram', $this->threads_share_to_instagram);
        $payload->field('threads_share_to_instagram_dark_mode', $this->threads_share_to_instagram_dark_mode);
        $payload->field('threads_enable_reply_approvals', $this->threads_enable_reply_approvals);
        $payload->field('threads_is_made_with_ai', $this->threads_is_made_with_ai);
        $payload->json('threads_text_spoilers', $this->threads_text_spoilers);
        if ($type === UploadType::Text) {
            $payload->field('threads_gif_id', $this->threads_gif_id);
            $payload->field('threads_ghost_post', $this->threads_ghost_post);
            $payload->field('threads_long_text_as_post', $this->threads_long_text_as_post);
        } else {
            $payload->field('threads_spoiler_media', $this->threads_spoiler_media);
        }

        if ($type === UploadType::Photos) {
            $payload->field('threads_thread_media_layout', $this->threads_thread_media_layout);
            $payload->json('threads_alt_text', $this->threads_alt_text);
        }

        $payload->field('threads_topic_tag', $this->threads_topic_tag);
        $payload->field('threads_title', $this->threads_title);
        $payload->field('threads_first_comment', $this->threads_first_comment);
        $payload->field('threads_reply_control', $this->threads_reply_control);
        $payload->field('threads_reply_to_id', $this->threads_reply_to_id);
        $payload->field('threads_quote_post_id', $this->threads_quote_post_id);

        if ($type === UploadType::Video) {
            $payload->field(is_array($this->threads_alt_text) ? 'threads_alt_text[]' : 'threads_alt_text', $this->threads_alt_text);
        }

        if ($type === UploadType::Text) {
            $payload->field('threads_link_attachment', $this->threads_link_attachment);
            $payload->field('threads_poll_options[]', $this->threads_poll_options);
            $payload->field('threads_auto_publish_text', $this->threads_auto_publish_text);
        }
    }
}
