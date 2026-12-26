<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

/** A comment as its platform returns it. Each platform fills its own subset of the fields. */
final readonly class CommentData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  array<array-key, mixed>  $from  Facebook author object
     * @param  array<array-key, mixed>  $parent  Facebook parent comment object
     * @param  array<array-key, mixed>  $attachment  Facebook attachment object
     */
    public function __construct(
        array $raw,
        public ?string $id = null,
        public ?string $text = null,
        public ?string $timestamp = null,
        public ?CommentUserData $user = null,
        public ?string $username = null,
        public ?int $like_count = null,
        public ?bool $hidden = null,
        public ?string $parent_id = null,
        public ?bool $is_owner = null,
        public ?string $message = null,
        public array $from = [],
        public ?string $created_time = null,
        public ?bool $is_hidden = null,
        public ?bool $can_hide = null,
        public ?int $comment_count = null,
        public array $parent = [],
        public ?string $permalink_url = null,
        public array $attachment = [],
        public ?string $comment_urn = null,
        public ?string $comment_id = null,
        public ?string $author = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            id: self::stringOrNull($raw['id'] ?? null),
            text: self::stringOrNull($raw['text'] ?? null),
            timestamp: self::stringOrNull($raw['timestamp'] ?? null),
            user: is_array($raw['user'] ?? null) ? CommentUserData::fromArray($raw['user']) : null,
            username: self::stringOrNull($raw['username'] ?? null),
            like_count: self::intOrNull($raw['like_count'] ?? null),
            hidden: self::boolOrNull($raw['hidden'] ?? null),
            parent_id: self::stringOrNull($raw['parent_id'] ?? null),
            is_owner: self::boolOrNull($raw['is_owner'] ?? null),
            message: self::stringOrNull($raw['message'] ?? null),
            from: self::arrayOrEmpty($raw['from'] ?? null),
            created_time: self::stringOrNull($raw['created_time'] ?? null),
            is_hidden: self::boolOrNull($raw['is_hidden'] ?? null),
            can_hide: self::boolOrNull($raw['can_hide'] ?? null),
            comment_count: self::intOrNull($raw['comment_count'] ?? null),
            parent: self::arrayOrEmpty($raw['parent'] ?? null),
            permalink_url: self::stringOrNull($raw['permalink_url'] ?? null),
            attachment: self::arrayOrEmpty($raw['attachment'] ?? null),
            comment_urn: self::stringOrNull($raw['comment_urn'] ?? null),
            comment_id: self::stringOrNull($raw['comment_id'] ?? null),
            author: self::stringOrNull($raw['author'] ?? null),
        );
    }
}
