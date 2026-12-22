<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class RetryResultData extends ResponseData
{
    public function __construct(
        array $raw,
        public ?string $request_id = null,
        public ?bool $success = null,
        public ?string $post_url = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::stringOrNull($raw['request_id'] ?? null),
            self::boolOrNull($raw['success'] ?? null),
            self::stringOrNull($raw['post_url'] ?? null),
        );
    }
}
