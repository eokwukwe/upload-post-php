<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use IteratorAggregate;
use Softgeng\UploadPost\Data\Concerns\HasPlatformEntries;
use Softgeng\UploadPost\Enums\Platform;

/** @implements IteratorAggregate<string, PlatformUploadResult> */
final readonly class UploadResults implements IteratorAggregate
{
    use HasPlatformEntries;

    public function __construct(
        public ?PlatformUploadResult $tiktok = null,
        public ?PlatformUploadResult $instagram = null,
        public ?PlatformUploadResult $youtube = null,
        public ?PlatformUploadResult $linkedin = null,
        public ?PlatformUploadResult $facebook = null,
        public ?PlatformUploadResult $threads = null,
        public ?PlatformUploadResult $x = null,
    ) {}

    /** @param array<array-key, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $results = [];
        foreach ($raw as $key => $value) {
            if (! is_array($value)) {
                continue;
            }

            $result = PlatformUploadResult::fromArray($value, is_string($key) ? $key : null);
            if ($result->platform !== null && Platform::tryFrom($result->platform) !== null) {
                $results[$result->platform] ??= $result;
            }
        }

        return new self(...$results);
    }
}
