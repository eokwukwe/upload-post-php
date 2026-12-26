<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;

/** A share of followers by city. `percentage` is a fraction of 1. */
final readonly class CityShareData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(array $raw, public ?string $city = null, public ?float $percentage = null)
    {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self($raw, self::stringOrNull($raw['city'] ?? null), self::floatOrNull($raw['percentage'] ?? null));
    }
}
