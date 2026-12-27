<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\UsageData;
use Softgeng\UploadPost\Data\UserPreferencesData;
use Softgeng\UploadPost\Enums\AccountPlan;

final readonly class CurrentUserResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  UsageData|null  $api_usage  Monthly upload allowance; null only when the account data cannot be read
     * @param  UsageData|null  $analyze_shorts  AI Shorts analyses of the current window
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $message = null,
        public ?string $email = null,
        public ?AccountPlan $plan = null,
        public ?UsageData $api_usage = null,
        public ?UsageData $analyze_shorts = null,
        public ?UserPreferencesData $preferences = null,
        public ?bool $auto_upgrade_enabled = null,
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
            email: self::stringOrNull($raw['email'] ?? null),
            plan: AccountPlan::tryFrom(self::stringOrNull($raw['plan'] ?? null) ?? ''),
            api_usage: is_array($raw['api_usage'] ?? null) ? UsageData::fromArray($raw['api_usage']) : null,
            analyze_shorts: is_array($raw['analyze_shorts'] ?? null) ? UsageData::fromArray($raw['analyze_shorts']) : null,
            preferences: is_array($raw['preferences'] ?? null) ? UserPreferencesData::fromArray($raw['preferences']) : null,
            auto_upgrade_enabled: self::boolOrNull($raw['auto_upgrade_enabled'] ?? null),
        );
    }
}
