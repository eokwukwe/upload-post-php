<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;

final readonly class AudienceData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<CountryShareData>  $countries
     * @param  list<CityShareData>  $cities
     * @param  list<AgeShareData>  $ages
     * @param  list<GenderShareData>  $genders
     */
    public function __construct(
        array $raw,
        public array $countries = [],
        public array $cities = [],
        public array $ages = [],
        public array $genders = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::listOf($raw['countries'] ?? null, static fn (array $item): CountryShareData => CountryShareData::fromArray($item)),
            self::listOf($raw['cities'] ?? null, static fn (array $item): CityShareData => CityShareData::fromArray($item)),
            self::listOf($raw['ages'] ?? null, static fn (array $item): AgeShareData => AgeShareData::fromArray($item)),
            self::listOf($raw['genders'] ?? null, static fn (array $item): GenderShareData => GenderShareData::fromArray($item)),
        );
    }
}
