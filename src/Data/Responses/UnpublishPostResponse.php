<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

final readonly class UnpublishPostResponse extends ApiResponse
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $message = null,
        public ?string $platform = null,
        public ?string $deleted_id = null,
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
            platform: self::stringOrNull($raw['platform'] ?? null),
            deleted_id: self::stringOrNull($raw['deleted_id'] ?? null),
        );
    }
}
