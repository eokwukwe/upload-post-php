<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use IteratorAggregate;
use Softgeng\UploadPost\Data\Analytics\ProfileAnalyticsData;
use Softgeng\UploadPost\Data\Concerns\HasPlatformEntries;

/**
 * The body is keyed by the requested platforms.
 *
 * @implements IteratorAggregate<string, ProfileAnalyticsData>
 */
final readonly class AnalyticsResponse extends ApiResponse implements IteratorAggregate
{
    use HasPlatformEntries;

    private const string ENTRY = ProfileAnalyticsData::class;

    /** @param array<array-key, mixed> $raw */
    public function __construct(
        array $raw,
        public ?ProfileAnalyticsData $tiktok = null,
        public ?ProfileAnalyticsData $instagram = null,
        public ?ProfileAnalyticsData $youtube = null,
        public ?ProfileAnalyticsData $linkedin = null,
        public ?ProfileAnalyticsData $facebook = null,
        public ?ProfileAnalyticsData $threads = null,
        public ?ProfileAnalyticsData $x = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<array-key, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self($raw, ...self::platformEntries($raw));
    }
}
