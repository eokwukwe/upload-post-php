<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class QueueAutoSlotsInfoData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  array<string, QueueAutoSlotsPlatformData>  $platforms  Keyed by network name
     */
    public function __construct(
        array $raw,
        public ?string $computed_at = null,
        public ?string $timezone = null,
        public ?int $count = null,
        public ?string $status = null,
        public array $platforms = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $platforms = [];
        foreach (self::arrayOrEmpty($raw['platforms'] ?? null) as $platform => $entry) {
            if (is_string($platform) && is_array($entry)) {
                $platforms[$platform] = QueueAutoSlotsPlatformData::fromArray($entry);
            }
        }

        return new self(
            $raw,
            computed_at: self::stringOrNull($raw['computed_at'] ?? null),
            timezone: self::stringOrNull($raw['timezone'] ?? null),
            count: self::intOrNull($raw['count'] ?? null),
            status: self::stringOrNull($raw['status'] ?? null),
            platforms: $platforms,
        );
    }
}
