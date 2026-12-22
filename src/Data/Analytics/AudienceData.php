<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;

final readonly class AudienceData extends ResponseData
{
    public function __construct(
        array $raw,
        /** @var array<int|string, mixed> */
        public array $countries = [],
        /** @var array<int|string, mixed> */
        public array $cities = [],
        /** @var array<int|string, mixed> */
        public array $ages = [],
        /** @var array<int|string, mixed> */
        public array $genders = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::arrayOrEmpty($raw['countries'] ?? null),
            self::arrayOrEmpty($raw['cities'] ?? null),
            self::arrayOrEmpty($raw['ages'] ?? null),
            self::arrayOrEmpty($raw['genders'] ?? null),
        );
    }
}
