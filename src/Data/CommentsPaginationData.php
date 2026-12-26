<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class CommentsPaginationData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(array $raw, public ?string $next_cursor = null, public ?bool $has_next = null)
    {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self($raw, self::stringOrNull($raw['next_cursor'] ?? null), self::boolOrNull($raw['has_next'] ?? null));
    }
}
