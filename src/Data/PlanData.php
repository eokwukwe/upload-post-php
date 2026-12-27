<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Enums\AccountPlan;
use Softgeng\UploadPost\Enums\PlanAddon;

final readonly class PlanData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  PlanAddon|null  $addon  Null when the step has no extra profiles add-on
     * @param  PlanPriceData|null  $price  Only on the auto-upgrade next_step
     */
    public function __construct(
        array $raw,
        public ?AccountPlan $plan = null,
        public ?PlanAddon $addon = null,
        public ?int $profiles_limit = null,
        public ?PlanPriceData $price = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            plan: AccountPlan::tryFrom(self::stringOrNull($raw['plan'] ?? null) ?? ''),
            addon: PlanAddon::tryFrom(self::stringOrNull($raw['addon'] ?? null) ?? ''),
            profiles_limit: self::intOrNull($raw['profiles_limit'] ?? null),
            price: is_array($raw['price'] ?? null) ? PlanPriceData::fromArray($raw['price']) : null,
        );
    }
}
