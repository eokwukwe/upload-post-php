<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

final readonly class ScheduledThumbnailResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  int|null  $retry_after  Seconds to wait when another request is still building the thumbnail (202)
     */
    public function __construct(
        array $raw,
        public ?string $job_id = null,
        public ?string $thumbnail_url = null,
        public ?int $retry_after = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::stringOrNull($raw['job_id'] ?? null),
            self::stringOrNull($raw['thumbnail_url'] ?? null),
            self::intOrNull($raw['retry_after'] ?? null),
        );
    }
}
