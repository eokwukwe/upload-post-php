<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\UserPreferencesData;

final readonly class UserPreferencesResponse extends ApiResponse
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?UserPreferencesData $preferences = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $preferences = $raw['preferences'] ?? null;

        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            preferences: is_array($preferences) ? UserPreferencesData::fromArray($preferences) : null,
        );
    }
}
