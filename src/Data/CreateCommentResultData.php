<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

/** TikTok's own result object for a created comment. */
final readonly class CreateCommentResultData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(array $raw, public ?string $comment_id = null)
    {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self($raw, self::stringOrNull($raw['comment_id'] ?? null));
    }
}
