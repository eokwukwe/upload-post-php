<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Support\Arr;

final readonly class GoogleBusinessReviewData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?string $name = null,
        public ?GoogleBusinessReviewerData $reviewer = null,
        public ?string $star_rating = null,
        public ?string $comment = null,
        public ?string $create_time = null,
        public ?string $update_time = null,
        public ?GoogleBusinessReviewReplyData $review_reply = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::stringOrNull(Arr::get($raw, 'name')),
            is_array(Arr::get($raw, 'reviewer')) ? GoogleBusinessReviewerData::fromArray(Arr::get($raw, 'reviewer')) : null,
            self::stringOrNull(Arr::get($raw, 'starRating') ?? Arr::get($raw, 'star_rating')),
            self::stringOrNull(Arr::get($raw, 'comment')),
            self::stringOrNull(Arr::get($raw, 'createTime') ?? Arr::get($raw, 'create_time')),
            self::stringOrNull(Arr::get($raw, 'updateTime') ?? Arr::get($raw, 'update_time')),
            is_array(Arr::get($raw, 'reviewReply'))
                ? GoogleBusinessReviewReplyData::fromArray(Arr::get($raw, 'reviewReply'))
                : (is_array(Arr::get($raw, 'review_reply')) ? GoogleBusinessReviewReplyData::fromArray(Arr::get($raw, 'review_reply')) : null),
        );
    }
}
