<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

final readonly class DeleteCommentResponse extends ApiResponse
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
            self::boolOrNull($raw['success'] ?? null),
            self::stringOrNull($raw['message'] ?? null),
            self::stringOrNull($raw['platform'] ?? null),
            self::stringOrNull($raw['deleted_id'] ?? null),
        );
    }
}
