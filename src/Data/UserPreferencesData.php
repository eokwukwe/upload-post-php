<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Enums\WeekStartDay;

final readonly class UserPreferencesData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?WeekStartDay $weekStartDay = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $day = self::intOrNull($raw['weekStartDay'] ?? null);

        return new self(
            $raw,
            weekStartDay: $day === null ? null : WeekStartDay::tryFrom($day),
        );
    }
}
