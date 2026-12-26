<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;

/** A share of followers by age range. `percentage` is a fraction of 1. */
final readonly class AgeShareData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(array $raw, public ?string $age = null, public ?float $percentage = null)
    {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self($raw, self::stringOrNull($raw['age'] ?? null), self::floatOrNull($raw['percentage'] ?? null));
    }
}
