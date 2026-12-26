<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;

/** Each property maps a segment, such as `25-34`, `F` or `ES`, to its follower count. */
final readonly class DemographicsData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  array<array-key, int>  $age
     * @param  array<array-key, int>  $gender
     * @param  array<array-key, int>  $country
     * @param  array<array-key, int>  $city
     */
    public function __construct(
        array $raw,
        public array $age = [],
        public array $gender = [],
        public array $country = [],
        public array $city = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::intMap($raw['age'] ?? null),
            self::intMap($raw['gender'] ?? null),
            self::intMap($raw['country'] ?? null),
            self::intMap($raw['city'] ?? null),
        );
    }
}
