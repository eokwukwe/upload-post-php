<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use IteratorAggregate;
use Softgeng\UploadPost\Data\Concerns\HasPlatformEntries;

/**
 * Upload endpoints return `results` keyed by platform name.
 *
 * @implements IteratorAggregate<string, PlatformUploadResult>
 */
final readonly class UploadResults implements IteratorAggregate
{
    use HasPlatformEntries;

    private const string ENTRY = PlatformUploadResult::class;

    public function __construct(
        public ?PlatformUploadResult $tiktok = null,
        public ?PlatformUploadResult $instagram = null,
        public ?PlatformUploadResult $youtube = null,
        public ?PlatformUploadResult $linkedin = null,
        public ?PlatformUploadResult $facebook = null,
        public ?PlatformUploadResult $threads = null,
        public ?PlatformUploadResult $x = null,
    ) {}
}
