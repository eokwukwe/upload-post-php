<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\HistoryStatus;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Support\Iso8601;

final readonly class HistoryQueryData
{
    use InteractsWithData;

    public function __construct(
        public ?int $page = null,
        public ?int $limit = null,
        public ?Platform $platform = null,
        public ?HistoryStatus $status = null,
        public ?string $profile_username = null,
        public ?string $request_id = null,
        public ?string $job_id = null,
        public ?string $external_id = null,
        public ?string $start = null,
        public ?string $end = null,
    ) {
        foreach (['start' => $this->start, 'end' => $this->end] as $field => $date) {
            if ($date !== null && trim($date) !== '' && ! Iso8601::isDate($date)) {
                throw new InvalidArgumentException("{$field} must be a valid ISO 8601 date.");
            }
        }
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        $data = self::input($data);

        return new self(
            page: self::requestInt($data['page'] ?? null, 'page'),
            limit: self::requestInt($data['limit'] ?? null, 'limit'),
            platform: isset($data['platform']) ? self::platformFrom($data['platform'], 'platform') : null,
            status: self::requestEnum($data['status'] ?? null, 'status', HistoryStatus::class),
            profile_username: self::requestString($data['profile_username'] ?? null, 'profile_username'),
            request_id: self::requestString($data['request_id'] ?? null, 'request_id'),
            job_id: self::requestString($data['job_id'] ?? null, 'job_id'),
            external_id: self::requestString($data['external_id'] ?? null, 'external_id'),
            start: self::requestString($data['start'] ?? null, 'start'),
            end: self::requestString($data['end'] ?? null, 'end'),
        );
    }

    /** @return array<string, string> */
    public function toQuery(): array
    {
        return array_filter([
            'page' => $this->page === null ? null : (string) $this->page,
            'limit' => $this->limit === null ? null : (string) $this->limit,
            'platform' => $this->platform?->value,
            'status' => $this->status?->value,
            'profile_username' => $this->profile_username,
            'request_id' => $this->request_id,
            'job_id' => $this->job_id,
            'external_id' => $this->external_id,
            'start' => $this->start,
            'end' => $this->end,
        ], static fn (?string $value): bool => $value !== null && trim($value) !== '');
    }
}
