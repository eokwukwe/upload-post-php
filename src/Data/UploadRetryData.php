<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class UploadRetryData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<PlatformUploadResult>  $results
     */
    public function __construct(
        array $raw,
        public ?string $request_id = null,
        public ?string $retry_of_request_id = null,
        public array $results = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::stringOrNull($raw['request_id'] ?? null),
            self::stringOrNull($raw['retry_of_request_id'] ?? null),
            self::listOf($raw['results'] ?? null, PlatformUploadResult::fromArray(...)),
        );
    }
}
