<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\PlatformUploadResult;
use Softgeng\UploadPost\Data\UploadRetryData;
use Softgeng\UploadPost\Enums\UploadStatus;
use Softgeng\UploadPost\Support\Arr;

final readonly class StatusResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<PlatformUploadResult>  $results
     * @param  list<UploadRetryData>  $retries
     */
    public function __construct(
        array $raw,
        public ?string $request_id = null,
        public ?string $job_id = null,
        public ?string $external_id = null,
        public ?UploadStatus $status = null,
        public ?int $completed = null,
        public ?int $total = null,
        public array $results = [],
        public ?string $last_update = null,
        public ?string $message = null,
        public ?string $approval_id = null,
        public array $retries = [],
    ) {
        parent::__construct($raw);
    }

    /**
     * @param  array<string, mixed>  $raw
     */
    public static function fromArray(array $raw): self
    {
        return new self(
            raw: $raw,
            request_id: self::stringOrNull(Arr::get($raw, 'request_id')),
            job_id: self::stringOrNull(Arr::get($raw, 'job_id')),
            external_id: self::stringOrNull(Arr::get($raw, 'external_id')),
            status: UploadStatus::tryFrom(self::stringOrNull(Arr::get($raw, 'status')) ?? ''),
            completed: self::intOrNull(Arr::get($raw, 'completed')),
            total: self::intOrNull(Arr::get($raw, 'total')),
            results: self::listOf($raw['results'] ?? null, PlatformUploadResult::fromArray(...)),
            last_update: self::stringOrNull(Arr::get($raw, 'last_update')),
            message: self::stringOrNull(Arr::get($raw, 'message')),
            approval_id: self::stringOrNull($raw['approval_id'] ?? null),
            retries: self::listOf($raw['retries'] ?? null, UploadRetryData::fromArray(...)),
        );
    }
}
