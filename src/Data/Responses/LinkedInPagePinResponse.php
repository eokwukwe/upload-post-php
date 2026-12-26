<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

final readonly class LinkedInPagePinResponse extends ApiResponse
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $linkedin_page_id = null,
        public ?string $linkedin_page_name = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            linkedin_page_id: self::stringOrNull($raw['linkedin_page_id'] ?? null),
            linkedin_page_name: self::stringOrNull($raw['linkedin_page_name'] ?? null),
        );
    }
}
