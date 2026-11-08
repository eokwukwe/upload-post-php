<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Support\Arr;

final readonly class ThreadsPublishingQuotaData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?int $used = null,
        public ?int $limit = null,
        public ?int $remaining = null,
        public ?int $window_seconds = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::intOrNull(Arr::get($raw, 'used')),
            self::intOrNull(Arr::get($raw, 'limit')),
            self::intOrNull(Arr::get($raw, 'remaining')),
            self::intOrNull(Arr::get($raw, 'window_seconds')),
        );
    }
}
