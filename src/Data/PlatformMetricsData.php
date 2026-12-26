<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class PlatformMetricsData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<string>  $available_metrics
     * @param  array<string, string>  $metric_labels
     */
    public function __construct(
        array $raw,
        public ?string $primary_impressions_field = null,
        public array $available_metrics = [],
        public array $metric_labels = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::stringOrNull($raw['primary_impressions_field'] ?? null),
            self::stringsOf($raw['available_metrics'] ?? null),
            self::stringMap($raw['metric_labels'] ?? null),
        );
    }
}
