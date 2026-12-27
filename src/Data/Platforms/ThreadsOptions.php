<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Platforms;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\ThreadsReplyControl;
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
        public ?ThreadsReplyControl $threads_reply_control = null,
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
        self::stringListOrStringOrNull($threads_alt_text, 'threads_alt_text');
        if (! array_is_list($threads_text_spoilers)) {
            throw new InvalidArgumentException('threads_text_spoilers must be a list.');
        }
        $ranges = [];
        foreach ($threads_text_spoilers as $range) {
            if (! is_array($range) || count($range) !== 2 || ! is_int($range['offset'] ?? null) || ! is_int($range['length'] ?? null)) {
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
        $ranges = self::isBlank($data['threads_text_spoilers'] ?? null) ? [] : $data['threads_text_spoilers'];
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
            threads_reply_control: self::requestEnum($data['threads_reply_control'] ?? null, 'threads_reply_control', ThreadsReplyControl::class),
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
        return self::withoutBlankValues(['threads_reply_control' => $this->threads_reply_control?->value] + get_object_vars($this));
    }

    public function addTo(MultipartPayload $payload): void
    {
        $payload->field('threads_location_id', $this->threads_location_id)
            ->field('threads_allowlisted_country_codes', $this->threads_allowlisted_country_codes)
            ->field('threads_share_to_instagram', $this->threads_share_to_instagram)
            ->field('threads_share_to_instagram_dark_mode', $this->threads_share_to_instagram_dark_mode)
            ->field('threads_enable_reply_approvals', $this->threads_enable_reply_approvals)
            ->field('threads_is_made_with_ai', $this->threads_is_made_with_ai)
            ->json('threads_text_spoilers', $this->threads_text_spoilers)
            ->field('threads_gif_id', $this->threads_gif_id)
            ->field('threads_ghost_post', $this->threads_ghost_post)
            ->field('threads_long_text_as_post', $this->threads_long_text_as_post)
            ->field('threads_spoiler_media', $this->threads_spoiler_media)
            ->field('threads_thread_media_layout', $this->threads_thread_media_layout)
            // Both media endpoints document threads_alt_text[] for one alt text per item.
            ->field(is_array($this->threads_alt_text) ? 'threads_alt_text[]' : 'threads_alt_text', $this->threads_alt_text)
            ->field('threads_topic_tag', $this->threads_topic_tag)
            ->field('threads_title', $this->threads_title)
            ->field('threads_first_comment', $this->threads_first_comment)
            ->field('threads_reply_control', $this->threads_reply_control)
            ->field('threads_reply_to_id', $this->threads_reply_to_id)
            ->field('threads_quote_post_id', $this->threads_quote_post_id)
            ->field('threads_link_attachment', $this->threads_link_attachment)
            ->field('threads_poll_options[]', $this->threads_poll_options)
            ->field('threads_auto_publish_text', $this->threads_auto_publish_text);
    }
}
