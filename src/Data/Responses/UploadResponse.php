<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\UploadResults;
use Softgeng\UploadPost\Data\UsageData;
use Softgeng\UploadPost\Enums\UploadStatus;
use Softgeng\UploadPost\Support\Arr;

final readonly class UploadResponse extends ApiResponse
{
    /**
     * @param  array<int|string, mixed>  $raw
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $message = null,
        public ?string $request_id = null,
        public ?int $total_platforms = null,
        public ?string $job_id = null,
        public ?string $scheduled_date = null,
        public ?string $queue_slot = null,
        public UploadResults $results = new UploadResults,
        public ?UsageData $usage = null,
        public ?bool $pending_approval = null,
        public ?string $approval_id = null,
        public ?UploadStatus $approval_status = null,
        public ?bool $queued = null,
        public ?bool $idempotent_replay = null,
    ) {
        parent::__construct($raw);
    }

    /**
     * @param  array<int|string, mixed>  $raw
     */
    public static function fromArray(array $raw): self
    {
        return new self(
            raw: $raw,
            success: self::boolOrNull(Arr::get($raw, 'success')),
            message: self::stringOrNull(Arr::get($raw, 'message')),
            request_id: self::stringOrNull(Arr::get($raw, 'request_id')),
            total_platforms: self::intOrNull(Arr::get($raw, 'total_platforms')),
            job_id: self::stringOrNull(Arr::get($raw, 'job_id')),
            scheduled_date: self::stringOrNull(Arr::get($raw, 'scheduled_date')),
            queue_slot: self::stringOrNull($raw['queue_slot'] ?? null),
            results: UploadResults::fromArray(self::arrayOrEmpty($raw['results'] ?? null)),
            usage: is_array($raw['usage'] ?? null) ? UsageData::fromArray($raw['usage']) : null,
            pending_approval: self::boolOrNull($raw['pending_approval'] ?? null),
            approval_id: self::stringOrNull($raw['approval_id'] ?? null),
            approval_status: UploadStatus::tryFrom(self::stringOrNull($raw['approval_status'] ?? null) ?? ''),
            queued: self::boolOrNull($raw['queued'] ?? null),
            idempotent_replay: self::boolOrNull($raw['idempotent_replay'] ?? null),
        );
    }
}
