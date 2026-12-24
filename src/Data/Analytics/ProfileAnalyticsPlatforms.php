<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use IteratorAggregate;
use Softgeng\UploadPost\Data\Concerns\HasPlatformEntries;

/** @implements IteratorAggregate<string, ProfileAnalyticsData> */
final readonly class ProfileAnalyticsPlatforms implements IteratorAggregate
{
    use HasPlatformEntries;

    private const string ENTRY = ProfileAnalyticsData::class;

    public function __construct(
        public ?ProfileAnalyticsData $tiktok = null,
        public ?ProfileAnalyticsData $instagram = null,
        public ?ProfileAnalyticsData $youtube = null,
        public ?ProfileAnalyticsData $linkedin = null,
        public ?ProfileAnalyticsData $facebook = null,
        public ?ProfileAnalyticsData $threads = null,
        public ?ProfileAnalyticsData $x = null,
    ) {}
}
