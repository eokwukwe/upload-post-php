<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Platforms;

use Softgeng\UploadPost\Data\Concerns\InteractsWithData;

final readonly class ThreadsOptions
{
    use InteractsWithData;

    /**
     * @param  list<string>  $threads_alt_text
     * @param  list<string>  $threads_poll_options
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
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);

        return new self(
            threads_long_text_as_post: self::requestBool($data['threads_long_text_as_post'] ?? null, 'threads_long_text_as_post'),
            threads_thread_media_layout: self::stringOrNull($data['threads_thread_media_layout'] ?? null),
            threads_topic_tag: self::stringOrNull($data['threads_topic_tag'] ?? null),
            threads_alt_text: self::stringListOrStringOrNull($data['threads_alt_text'] ?? null),
            threads_reply_control: self::stringOrNull($data['threads_reply_control'] ?? null),
            threads_reply_to_id: self::stringOrNull($data['threads_reply_to_id'] ?? null),
            threads_quote_post_id: self::stringOrNull($data['threads_quote_post_id'] ?? null),
            threads_link_attachment: self::stringOrNull($data['threads_link_attachment'] ?? null),
            threads_poll_options: self::stringListFrom($data['threads_poll_options'] ?? []),
            threads_auto_publish_text: self::requestBool($data['threads_auto_publish_text'] ?? null, 'threads_auto_publish_text'),
            threads_title: self::stringOrNull($data['threads_title'] ?? null),
            threads_first_comment: self::stringOrNull($data['threads_first_comment'] ?? null),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'threads_long_text_as_post' => $this->threads_long_text_as_post,
            'threads_thread_media_layout' => $this->threads_thread_media_layout,
            'threads_topic_tag' => $this->threads_topic_tag,
            'threads_alt_text' => $this->threads_alt_text,
            'threads_reply_control' => $this->threads_reply_control,
            'threads_reply_to_id' => $this->threads_reply_to_id,
            'threads_quote_post_id' => $this->threads_quote_post_id,
            'threads_link_attachment' => $this->threads_link_attachment,
            'threads_poll_options' => $this->threads_poll_options,
            'threads_auto_publish_text' => $this->threads_auto_publish_text,
            'threads_title' => $this->threads_title,
            'threads_first_comment' => $this->threads_first_comment,
        ]);
    }
}
