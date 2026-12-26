<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use IteratorAggregate;
use Softgeng\UploadPost\Data\Concerns\HasPlatformEntries;
use Softgeng\UploadPost\Data\PlatformMetricsData;

/**
 * The body is keyed by platform.
 *
 * @implements IteratorAggregate<string, PlatformMetricsData>
 */
final readonly class PlatformMetricsResponse extends ApiResponse implements IteratorAggregate
{
    use HasPlatformEntries;

    private const string ENTRY = PlatformMetricsData::class;

    /** @param array<array-key, mixed> $raw */
    public function __construct(
        array $raw,
        public ?PlatformMetricsData $tiktok = null,
        public ?PlatformMetricsData $instagram = null,
        public ?PlatformMetricsData $youtube = null,
        public ?PlatformMetricsData $linkedin = null,
        public ?PlatformMetricsData $facebook = null,
        public ?PlatformMetricsData $threads = null,
        public ?PlatformMetricsData $x = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<array-key, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self($raw, ...self::platformEntries($raw));
    }
}
