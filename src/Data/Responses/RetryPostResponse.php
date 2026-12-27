<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

final readonly class RetryPostResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<string>  $retried_platforms
     * @param  list<string>  $skipped_platforms
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $message = null,
        public ?string $request_id = null,
        public ?string $job_id = null,
        public ?string $cloned_from = null,
        public array $retried_platforms = [],
        public array $skipped_platforms = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            message: self::stringOrNull($raw['message'] ?? null),
            // The retry runs under this new request_id; poll status with it.
            request_id: self::stringOrNull($raw['request_id'] ?? null),
            job_id: self::stringOrNull($raw['job_id'] ?? null),
            cloned_from: self::stringOrNull($raw['cloned_from'] ?? null),
            retried_platforms: self::stringsOf($raw['retried_platforms'] ?? null),
            skipped_platforms: self::stringsOf($raw['skipped_platforms'] ?? null),
        );
    }
}
