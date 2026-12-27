<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class AutoUpgradeData extends ResponseData
{
    public function __construct(
        array $raw,
        public ?PlanData $from = null,
        public ?PlanData $to = null,
        public ?float $amount = null,
        public ?string $currency = null,
        public ?string $invoice_id = null,
        public ?string $at = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $amount = $raw['amount'] ?? null;

        return new self(
            $raw,
            is_array($raw['from'] ?? null) ? PlanData::fromArray($raw['from']) : null,
            is_array($raw['to'] ?? null) ? PlanData::fromArray($raw['to']) : null,
            is_numeric($amount) ? (float) $amount : null,
            self::stringOrNull($raw['currency'] ?? null),
            self::stringOrNull($raw['invoice_id'] ?? null),
            self::stringOrNull($raw['at'] ?? null),
        );
    }
}
