<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\QueuePreviewSlotData;
use Softgeng\UploadPost\Enums\QueueSlotsMode;

final readonly class QueuePreviewResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<QueuePreviewSlotData>  $slots
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $timezone = null,
        public ?int $max_posts_per_slot = null,
        public ?QueueSlotsMode $slots_mode = null,
        public array $slots = [],
        public ?string $next_available = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            timezone: self::stringOrNull($raw['timezone'] ?? null),
            max_posts_per_slot: self::intOrNull($raw['max_posts_per_slot'] ?? null),
            slots_mode: QueueSlotsMode::tryFrom(self::stringOrNull($raw['slots_mode'] ?? null) ?? ''),
            slots: self::listOf($raw['slots'] ?? null, static fn (array $slot): QueuePreviewSlotData => QueuePreviewSlotData::fromArray($slot)),
            next_available: self::stringOrNull($raw['next_available'] ?? null),
        );
    }
}
