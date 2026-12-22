<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;

final readonly class HourlyActivityData extends ResponseData
{
    public function __construct(array $raw, public ?string $hour = null, public ?int $followers_online = null)
    {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self($raw, self::stringOrNull($raw['hour'] ?? null), self::intOrNull($raw['followers_online'] ?? null));
    }
}
