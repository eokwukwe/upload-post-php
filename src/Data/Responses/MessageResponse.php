<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

/**
 * Endpoints that answer only with success and an optional message.
 */
final readonly class MessageResponse extends ApiResponse
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $message = null,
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
        );
    }
}
