<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class QueueNextSlotData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?string $datetime_utc = null,
        public ?string $datetime_local = null,
        public ?string $timezone = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            datetime_utc: self::stringOrNull($raw['datetime_utc'] ?? null),
            datetime_local: self::stringOrNull($raw['datetime_local'] ?? null),
            timezone: self::stringOrNull($raw['timezone'] ?? null),
        );
    }
}
