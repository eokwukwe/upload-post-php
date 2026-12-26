<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

final readonly class FacebookPagePinResponse extends ApiResponse
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $facebook_page_id = null,
        public ?string $facebook_page_name = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            facebook_page_id: self::stringOrNull($raw['facebook_page_id'] ?? null),
            facebook_page_name: self::stringOrNull($raw['facebook_page_name'] ?? null),
        );
    }
}
