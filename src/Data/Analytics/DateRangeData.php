<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;

final readonly class DateRangeData extends ResponseData
{
    public function __construct(array $raw, public ?string $start_date = null, public ?string $end_date = null)
    {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self($raw, self::stringOrNull($raw['start_date'] ?? null), self::stringOrNull($raw['end_date'] ?? null));
    }
}
