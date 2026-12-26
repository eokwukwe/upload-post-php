<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class CommentUserData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(array $raw, public ?string $id = null, public ?string $username = null)
    {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self($raw, self::stringOrNull($raw['id'] ?? null), self::stringOrNull($raw['username'] ?? null));
    }
}
