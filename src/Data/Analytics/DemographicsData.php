<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;

final readonly class DemographicsData extends ResponseData
{
    public function __construct(
        array $raw,
        /** @var array<int|string, mixed> */
        public array $age = [],
        /** @var array<int|string, mixed> */
        public array $gender = [],
        /** @var array<int|string, mixed> */
        public array $country = [],
        /** @var array<int|string, mixed> */
        public array $city = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::arrayOrEmpty($raw['age'] ?? null),
            self::arrayOrEmpty($raw['gender'] ?? null),
            self::arrayOrEmpty($raw['country'] ?? null),
            self::arrayOrEmpty($raw['city'] ?? null),
        );
    }
}
