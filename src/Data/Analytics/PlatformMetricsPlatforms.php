<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use IteratorAggregate;
use Softgeng\UploadPost\Data\Concerns\HasPlatformEntries;
use Softgeng\UploadPost\Data\PlatformMetricsData;

/** @implements IteratorAggregate<string, PlatformMetricsData> */
final readonly class PlatformMetricsPlatforms implements IteratorAggregate
{
    use HasPlatformEntries;

    private const string ENTRY = PlatformMetricsData::class;

    public function __construct(
        public ?PlatformMetricsData $tiktok = null,
        public ?PlatformMetricsData $instagram = null,
        public ?PlatformMetricsData $youtube = null,
        public ?PlatformMetricsData $linkedin = null,
        public ?PlatformMetricsData $facebook = null,
        public ?PlatformMetricsData $threads = null,
        public ?PlatformMetricsData $x = null,
    ) {}
}
