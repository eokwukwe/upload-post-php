<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\Analytics\ProfileMetricsData;

final readonly class TotalImpressionsResponse extends ApiResponse
{
    /**
     * @param  array<int|string, mixed>  $raw
     * @param  array<array-key, mixed>  $per_platform  Platform to total, or metric to platform to total with `metrics`
     * @param  array<array-key, mixed>  $per_day  Date to total, or metric to date to total with `metrics`
     * @param  list<string>  $platforms_filter
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $profile_username = null,
        public ?string $start_date = null,
        public ?string $end_date = null,
        public ?int $total_impressions = null,
        public ?ProfileMetricsData $metrics = null,
        public array $per_platform = [],
        public array $per_day = [],
        public array $platforms_filter = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<int|string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::boolOrNull($raw['success'] ?? null),
            self::stringOrNull($raw['profile_username'] ?? null),
            self::stringOrNull($raw['start_date'] ?? null),
            self::stringOrNull($raw['end_date'] ?? null),
            self::intOrNull($raw['total_impressions'] ?? null),
            is_array($raw['metrics'] ?? null) ? ProfileMetricsData::fromArray($raw['metrics']) : null,
            self::arrayOrEmpty($raw['per_platform'] ?? null),
            self::arrayOrEmpty($raw['per_day'] ?? null),
            self::stringsOf($raw['platforms_filter'] ?? null),
        );
    }
}
