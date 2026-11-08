<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Support\Arr;

final readonly class InstagramPublishingLimitResponse extends ApiResponse
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $platform = null,
        public ?string $profile = null,
        public ?int $quota_usage = null,
        public ?int $quota_total = null,
        public ?int $quota_duration = null,
        public ?int $remaining = null,
        public ?bool $limit_reached = null,
        public ?string $fetched_at = null,
        public ?bool $cached = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::boolOrNull(Arr::get($raw, 'success')),
            self::stringOrNull(Arr::get($raw, 'platform')),
            self::stringOrNull(Arr::get($raw, 'profile')),
            self::intOrNull(Arr::get($raw, 'quota_usage')),
            self::intOrNull(Arr::get($raw, 'quota_total')),
            self::intOrNull(Arr::get($raw, 'quota_duration')),
            self::intOrNull(Arr::get($raw, 'remaining')),
            self::boolOrNull(Arr::get($raw, 'limit_reached')),
            self::stringOrNull(Arr::get($raw, 'fetched_at')),
            self::boolOrNull(Arr::get($raw, 'cached')),
        );
    }
}
