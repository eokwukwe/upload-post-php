<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\JwtProfileData;

final readonly class ValidateJwtResponse extends ApiResponse
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?JwtProfileData $profile = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $profile = $raw['profile'] ?? null;

        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            profile: is_array($profile) ? JwtProfileData::fromArray($profile) : null,
        );
    }
}
