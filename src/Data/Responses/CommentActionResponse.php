<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Enums\CommentAction;

final readonly class CommentActionResponse extends ApiResponse
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $platform = null,
        public ?CommentAction $action = null,
        public ?string $comment_id = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::boolOrNull($raw['success'] ?? null),
            self::stringOrNull($raw['platform'] ?? null),
            CommentAction::tryFrom(self::stringOrNull($raw['action'] ?? null) ?? ''),
            self::stringOrNull($raw['comment_id'] ?? null),
        );
    }
}
