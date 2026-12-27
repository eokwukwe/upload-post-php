<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Support\Iso8601;

final readonly class ScheduledPostsQueryData
{
    use InteractsWithData;

    public function __construct(
        public ?string $profile_username = null,
        public ?string $from = null,
        public ?string $to = null,
        public ?int $limit = null,
        public ?int $offset = null,
    ) {
        foreach (['from' => $from, 'to' => $to] as $field => $date) {
            if (! self::isBlank($date) && ! Iso8601::isDate($date)) {
                throw new InvalidArgumentException("{$field} must be a valid ISO 8601 date.");
            }
        }
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        $data = self::input($data);

        return new self(
            profile_username: self::requestString($data['profile_username'] ?? null, 'profile_username'),
            from: self::requestString($data['from'] ?? null, 'from'),
            to: self::requestString($data['to'] ?? null, 'to'),
            limit: self::requestInt($data['limit'] ?? null, 'limit'),
            offset: self::requestInt($data['offset'] ?? null, 'offset'),
        );
    }

    /** @return array<string, string> */
    public function toQuery(): array
    {
        return array_filter([
            'profile_username' => $this->profile_username,
            'from' => $this->from,
            'to' => $this->to,
            'limit' => $this->limit === null ? null : (string) $this->limit,
            'offset' => $this->offset === null ? null : (string) $this->offset,
        ], static fn (?string $value): bool => $value !== null && trim($value) !== '');
    }
}
