<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class PlanPriceData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  float|null  $amount  In currency units: 9.0 is 9
     * @param  string|null  $interval  month or year
     */
    public function __construct(
        array $raw,
        public ?float $amount = null,
        public ?string $currency = null,
        public ?string $interval = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            amount: self::floatOrNull($raw['amount'] ?? null),
            currency: self::stringOrNull($raw['currency'] ?? null),
            interval: self::stringOrNull($raw['interval'] ?? null),
        );
    }
}
