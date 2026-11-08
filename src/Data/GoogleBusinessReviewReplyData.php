<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Support\Arr;

final readonly class GoogleBusinessReviewReplyData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?string $comment = null,
        public ?string $update_time = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::stringOrNull(Arr::get($raw, 'comment')),
            self::stringOrNull(Arr::get($raw, 'updateTime') ?? Arr::get($raw, 'update_time')),
        );
    }
}
