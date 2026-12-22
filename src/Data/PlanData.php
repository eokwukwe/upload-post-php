<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class PlanData extends ResponseData
{
    public function __construct(
        array $raw,
        public ?string $plan = null,
        public ?string $addon = null,
        public ?int $profiles_limit = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::stringOrNull($raw['plan'] ?? null),
            self::stringOrNull($raw['addon'] ?? null),
            self::intOrNull($raw['profiles_limit'] ?? null),
        );
    }
}
