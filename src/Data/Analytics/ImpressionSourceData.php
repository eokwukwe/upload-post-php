<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;

/** Where a share of TikTok views came from, such as `For You`. `percentage` is a fraction of 1. */
final readonly class ImpressionSourceData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(array $raw, public ?string $impression_source = null, public ?float $percentage = null)
    {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self($raw, self::stringOrNull($raw['impression_source'] ?? null), self::floatOrNull($raw['percentage'] ?? null));
    }
}
