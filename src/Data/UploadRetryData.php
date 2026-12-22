<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class UploadRetryData extends ResponseData
{
    public function __construct(
        array $raw,
        public ?string $request_id = null,
        public ?string $retry_of_request_id = null,
        public UploadResults $results = new UploadResults,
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
            UploadResults::fromArray(self::arrayOrEmpty($raw['results'] ?? null)),
        );
    }
}
