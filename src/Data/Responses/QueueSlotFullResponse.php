<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

final readonly class QueueSlotFullResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<string>  $full_slots
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $message = null,
        public array $full_slots = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            message: self::stringOrNull($raw['message'] ?? null),
            full_slots: self::stringsOf($raw['full_slots'] ?? null),
        );
    }
}
