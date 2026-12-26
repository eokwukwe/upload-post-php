<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class MediaPaginationData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?int $limit = null,
        public ?string $next_cursor = null,
        public ?bool $has_more = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::intOrNull($raw['limit'] ?? null),
            self::stringOrNull($raw['next_cursor'] ?? null),
            self::boolOrNull($raw['has_more'] ?? null),
        );
    }
}
