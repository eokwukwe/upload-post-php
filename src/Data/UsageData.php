<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Support\Arr;

final readonly class UsageData extends ResponseData
{
    /**
     * Also the api_usage and analyze_shorts windows of getCurrentUser().
     *
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        array $raw,
        public ?int $count = null,
        public ?int $limit = null,
        public ?string $last_reset = null,
        public ?int $used = null,
        public ?int $remaining = null,
        public ?bool $unlimited = null,
        public ?string $resets_at = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::intOrNull(Arr::get($raw, 'count')),
            self::intOrNull(Arr::get($raw, 'limit')),
            self::stringOrNull(Arr::get($raw, 'last_reset')),
            self::intOrNull(Arr::get($raw, 'used')),
            self::intOrNull(Arr::get($raw, 'remaining')),
            self::boolOrNull(Arr::get($raw, 'unlimited')),
            self::stringOrNull(Arr::get($raw, 'resets_at')),
        );
    }
}
