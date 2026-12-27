<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Enums\PostAction;

final readonly class PostActionResponse extends ApiResponse
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $platform = null,
        public ?PostAction $action = null,
        public ?string $post_id = null,
        public ?bool $bookmarked = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            platform: self::stringOrNull($raw['platform'] ?? null),
            action: PostAction::tryFrom(self::stringOrNull($raw['action'] ?? null) ?? ''),
            post_id: self::stringOrNull($raw['post_id'] ?? null),
            bookmarked: self::boolOrNull($raw['bookmarked'] ?? null),
        );
    }
}
