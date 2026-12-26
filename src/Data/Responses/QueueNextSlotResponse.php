<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\QueueNextSlotData;

final readonly class QueueNextSlotResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  QueueNextSlotData|null  $next_slot  Null when no slot is free in the next 60 days
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?QueueNextSlotData $next_slot = null,
        public ?string $message = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $next = $raw['next_slot'] ?? null;

        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            next_slot: is_array($next) ? QueueNextSlotData::fromArray($next) : null,
            message: self::stringOrNull($raw['message'] ?? null),
        );
    }
}
