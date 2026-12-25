<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

final readonly class CancelScheduledPostResponse extends ApiResponse
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $message = null,
        public ?int $credits_refunded = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::boolOrNull($raw['success'] ?? null),
            self::stringOrNull($raw['message'] ?? null),
            self::intOrNull($raw['credits_refunded'] ?? null),
        );
    }
}
