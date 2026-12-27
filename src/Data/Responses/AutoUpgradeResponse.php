<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\AutoUpgradeData;
use Softgeng\UploadPost\Data\PlanData;
use Softgeng\UploadPost\Enums\AutoUpgradeIneligibleReason;

final readonly class AutoUpgradeResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  PlanData|null  $next_step  Carries price; null on Business and when not eligible
     * @param  list<AutoUpgradeData>  $history  Recent automatic steps; order them by at
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?bool $enabled = null,
        public ?bool $eligible = null,
        public ?AutoUpgradeIneligibleReason $ineligible_reason = null,
        public ?PlanData $current = null,
        public ?PlanData $next_step = null,
        public array $history = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            enabled: self::boolOrNull($raw['enabled'] ?? null),
            eligible: self::boolOrNull($raw['eligible'] ?? null),
            ineligible_reason: AutoUpgradeIneligibleReason::tryFrom(self::stringOrNull($raw['ineligible_reason'] ?? null) ?? ''),
            current: is_array($raw['current'] ?? null) ? PlanData::fromArray($raw['current']) : null,
            next_step: is_array($raw['next_step'] ?? null) ? PlanData::fromArray($raw['next_step']) : null,
            history: self::listOf($raw['history'] ?? null, AutoUpgradeData::fromArray(...)),
        );
    }
}
