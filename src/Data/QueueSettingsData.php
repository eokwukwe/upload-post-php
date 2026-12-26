<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Enums\QueueSlotsMode;

final readonly class QueueSettingsData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<QueueSettingsSlotData>  $slots
     * @param  list<int>  $days_of_week
     * @param  list<string>  $full_slots
     * @param  list<QueueSettingsSlotData>  $effective_slots  The slots the queue fills now
     * @param  list<QueueSettingsSlotData>  $auto_slots  Auto mode only
     * @param  list<string>  $auto_platforms  Auto mode only; empty means every connected network
     */
    public function __construct(
        array $raw,
        public ?string $timezone = null,
        public array $slots = [],
        public array $days_of_week = [],
        public ?int $max_posts_per_slot = null,
        public array $full_slots = [],
        public ?QueueSlotsMode $slots_mode = null,
        public array $effective_slots = [],
        public array $auto_slots = [],
        public ?QueueAutoSlotsInfoData $auto_slots_info = null,
        public array $auto_platforms = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $slot = static fn (array $item): QueueSettingsSlotData => QueueSettingsSlotData::fromArray($item);
        $info = $raw['auto_slots_info'] ?? null;

        return new self(
            $raw,
            timezone: self::stringOrNull($raw['timezone'] ?? null),
            slots: self::listOf($raw['slots'] ?? null, $slot),
            days_of_week: array_values(array_filter(array_map(self::intOrNull(...), self::arrayOrEmpty($raw['days_of_week'] ?? null)), is_int(...))),
            max_posts_per_slot: self::intOrNull($raw['max_posts_per_slot'] ?? null),
            full_slots: self::stringsOf($raw['full_slots'] ?? null),
            slots_mode: QueueSlotsMode::tryFrom(self::stringOrNull($raw['slots_mode'] ?? null) ?? ''),
            effective_slots: self::listOf($raw['effective_slots'] ?? null, $slot),
            auto_slots: self::listOf($raw['auto_slots'] ?? null, $slot),
            auto_slots_info: is_array($info) ? QueueAutoSlotsInfoData::fromArray($info) : null,
            auto_platforms: self::stringsOf($raw['auto_platforms'] ?? null),
        );
    }
}
