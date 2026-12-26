<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;

/** A point of a TikTok per-second curve, such as `retention` or `engagement_likes`. `percentage` is a fraction of 1. */
final readonly class RetentionPointData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(array $raw, public ?string $second = null, public ?float $percentage = null)
    {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self($raw, self::stringOrNull($raw['second'] ?? null), self::floatOrNull($raw['percentage'] ?? null));
    }
}
