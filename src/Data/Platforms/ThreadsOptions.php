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

    public function validate(): void
    {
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
        if ($type === UploadType::Text) {
            $payload->field('threads_long_text_as_post', $this->threads_long_text_as_post);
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
