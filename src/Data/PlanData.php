<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Enums\AutoUpgradePlan;
use Softgeng\UploadPost\Enums\PlanAddon;

final readonly class PlanData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  PlanAddon|null  $addon  Null when the step has no extra profiles add-on
     */
    public function __construct(
        array $raw,
        public ?AutoUpgradePlan $plan = null,
        public ?PlanAddon $addon = null,
        public ?int $profiles_limit = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            plan: AutoUpgradePlan::tryFrom(self::stringOrNull($raw['plan'] ?? null) ?? ''),
            addon: PlanAddon::tryFrom(self::stringOrNull($raw['addon'] ?? null) ?? ''),
            profiles_limit: self::intOrNull($raw['profiles_limit'] ?? null),
        );
    }
}
