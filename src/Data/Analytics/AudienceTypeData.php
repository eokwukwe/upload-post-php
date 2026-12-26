<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;

/** A share of TikTok viewers, such as `New viewers`. `percentage` is a fraction of 1. */
final readonly class AudienceTypeData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(array $raw, public ?string $audience_type = null, public ?float $percentage = null)
    {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self($raw, self::stringOrNull($raw['audience_type'] ?? null), self::floatOrNull($raw['percentage'] ?? null));
    }
}
