<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use IteratorAggregate;
use Softgeng\UploadPost\Data\Concerns\HasPlatformEntries;
use Softgeng\UploadPost\Data\PostAnalyticsPlatformData;

/** @implements IteratorAggregate<string, PostAnalyticsPlatformData> */
final readonly class PostAnalyticsPlatforms implements IteratorAggregate
{
    use HasPlatformEntries;

    private const string ENTRY = PostAnalyticsPlatformData::class;

    public function __construct(
        public ?PostAnalyticsPlatformData $tiktok = null,
        public ?PostAnalyticsPlatformData $instagram = null,
        public ?PostAnalyticsPlatformData $youtube = null,
        public ?PostAnalyticsPlatformData $linkedin = null,
        public ?PostAnalyticsPlatformData $facebook = null,
        public ?PostAnalyticsPlatformData $threads = null,
        public ?PostAnalyticsPlatformData $x = null,
    ) {}
}
