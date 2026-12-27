<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Enums\ThreadsMediaType;

/**
 * Threads' own fields of a media item; a field Threads does not return is null or empty.
 */
final readonly class ThreadsMediaData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  string|null  $quoted_post  Id of the quoted post
     * @param  string|null  $reposted_post  Id of the reposted post
     * @param  array<array-key, mixed>  $text_entities  Spoiler ranges, as Threads returns them
     * @param  array<array-key, mixed>  $text_attachment
     * @param  array<array-key, mixed>  $poll_attachment  Options with vote percentages, `total_votes` and `expiration_timestamp`
     */
    public function __construct(
        array $raw,
        public ?ThreadsMediaType $media_type = null,
        public ?string $shortcode = null,
        public ?string $media_product_type = null,
        public ?bool $is_quote_post = null,
        public ?string $quoted_post = null,
        public ?string $reposted_post = null,
        public ?string $topic_tag = null,
        public ?string $gif_url = null,
        public ?string $link_attachment_url = null,
        public ?string $alt_text = null,
        public ?bool $is_spoiler_media = null,
        public array $text_entities = [],
        public array $text_attachment = [],
        public array $poll_attachment = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            media_type: ThreadsMediaType::tryFrom(self::stringOrNull($raw['media_type'] ?? null) ?? ''),
            shortcode: self::stringOrNull($raw['shortcode'] ?? null),
            media_product_type: self::stringOrNull($raw['media_product_type'] ?? null),
            is_quote_post: self::boolOrNull($raw['is_quote_post'] ?? null),
            // Threads returns both as an {id} object.
            quoted_post: self::stringOrNull(self::arrayOrEmpty($raw['quoted_post'] ?? null)['id'] ?? null),
            reposted_post: self::stringOrNull(self::arrayOrEmpty($raw['reposted_post'] ?? null)['id'] ?? null),
            topic_tag: self::stringOrNull($raw['topic_tag'] ?? null),
            gif_url: self::stringOrNull($raw['gif_url'] ?? null),
            link_attachment_url: self::stringOrNull($raw['link_attachment_url'] ?? null),
            alt_text: self::stringOrNull($raw['alt_text'] ?? null),
            is_spoiler_media: self::boolOrNull($raw['is_spoiler_media'] ?? null),
            text_entities: self::arrayOrEmpty($raw['text_entities'] ?? null),
            text_attachment: self::arrayOrEmpty($raw['text_attachment'] ?? null),
            poll_attachment: self::arrayOrEmpty($raw['poll_attachment'] ?? null),
        );
    }
}
