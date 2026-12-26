<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Data\Concerns\InteractsWithData;

final readonly class ScheduledPostsQueryData
{
    use InteractsWithData;

    public function __construct(
        public ?string $profile_username = null,
        public ?string $from = null,
        public ?string $to = null,
        public ?int $limit = null,
        public int $offset = 0,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);

        return new self(
            profile_username: self::requestString($data['profile_username'] ?? null, 'profile_username'),
            from: self::requestString($data['from'] ?? null, 'from'),
            to: self::requestString($data['to'] ?? null, 'to'),
            limit: self::requestInt($data['limit'] ?? null, 'limit'),
            offset: self::requestInt($data['offset'] ?? null, 'offset') ?? 0,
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
            'offset' => $this->offset === 0 ? null : (string) $this->offset,
        ], static fn (?string $value): bool => $value !== null && $value !== '');
    }
}
