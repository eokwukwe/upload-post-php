<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;

final readonly class AnalyticsTimeSeriesPointData extends ResponseData
{
    public function __construct(array $raw, public ?string $date = null, public ?int $value = null)
    {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self($raw, self::stringOrNull($raw['date'] ?? null), self::intOrNull($raw['value'] ?? null));
    }
}
