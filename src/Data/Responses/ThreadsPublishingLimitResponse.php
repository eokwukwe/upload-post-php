<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\ThreadsPublishingQuotaData;
use Softgeng\UploadPost\Support\Arr;

final readonly class ThreadsPublishingLimitResponse extends ApiResponse
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $platform = null,
        public ?ThreadsPublishingQuotaData $posts = null,
        public ?ThreadsPublishingQuotaData $replies = null,
        public ?ThreadsPublishingQuotaData $deletes = null,
        public ?ThreadsPublishingQuotaData $location_searches = null,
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
            is_array(Arr::get($raw, 'posts')) ? ThreadsPublishingQuotaData::fromArray(Arr::get($raw, 'posts')) : null,
            is_array(Arr::get($raw, 'replies')) ? ThreadsPublishingQuotaData::fromArray(Arr::get($raw, 'replies')) : null,
            is_array(Arr::get($raw, 'deletes')) ? ThreadsPublishingQuotaData::fromArray(Arr::get($raw, 'deletes')) : null,
            is_array(Arr::get($raw, 'location_searches')) ? ThreadsPublishingQuotaData::fromArray(Arr::get($raw, 'location_searches')) : null,
            self::stringOrNull(Arr::get($raw, 'fetched_at')),
            self::boolOrNull(Arr::get($raw, 'cached')),
        );
    }
}
