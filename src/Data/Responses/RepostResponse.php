<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

final readonly class RepostResponse extends ApiResponse
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $message = null,
        public ?string $platform = null,
        public ?string $post_id = null,
        public ?string $url = null,
        public ?string $parent_post_id = null,
        public ?string $author = null,
        public ?bool $reposted = null,
        public ?string $repost_id = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            message: self::stringOrNull($raw['message'] ?? null),
            platform: self::stringOrNull($raw['platform'] ?? null),
            post_id: self::stringOrNull($raw['post_id'] ?? null),
            url: self::stringOrNull($raw['url'] ?? null),
            parent_post_id: self::stringOrNull($raw['parent_post_id'] ?? null),
            author: self::stringOrNull($raw['author'] ?? null),
            reposted: self::boolOrNull($raw['reposted'] ?? null),
            repost_id: self::stringOrNull($raw['repost_id'] ?? null),
        );
    }
}
