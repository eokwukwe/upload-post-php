<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\UserProfileData;
use Softgeng\UploadPost\Enums\UserPlan;

final readonly class UserProfilesResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<UserProfileData>  $profiles
     * @param  int|null  $limit  The most profiles the current plan allows
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public array $profiles = [],
        public ?int $limit = null,
        public ?UserPlan $plan = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            profiles: self::listOf($raw['profiles'] ?? null, static fn (array $profile): UserProfileData => UserProfileData::fromArray($profile)),
            limit: self::intOrNull($raw['limit'] ?? null),
            plan: UserPlan::tryFrom(self::stringOrNull($raw['plan'] ?? null) ?? ''),
        );
    }
}
