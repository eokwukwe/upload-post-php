<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\AutoUpgradeData;
use Softgeng\UploadPost\Data\UserProfileData;

final readonly class CreateUserResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  AutoUpgradeData|null  $auto_upgrade  Only when auto-upgrade moved the plan up to make room for this profile
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?UserProfileData $profile = null,
        public ?AutoUpgradeData $auto_upgrade = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $profile = $raw['profile'] ?? null;
        $autoUpgrade = $raw['auto_upgrade'] ?? null;

        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            profile: is_array($profile) ? UserProfileData::fromArray($profile) : null,
            auto_upgrade: is_array($autoUpgrade) ? AutoUpgradeData::fromArray($autoUpgrade) : null,
        );
    }
}
