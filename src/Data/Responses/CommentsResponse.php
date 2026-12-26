<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\CommentData;
use Softgeng\UploadPost\Data\CommentsPaginationData;
use Softgeng\UploadPost\Enums\LiveLimitReason;

final readonly class CommentsResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<CommentData>  $comments
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public array $comments = [],
        public ?CommentsPaginationData $pagination = null,
        public ?bool $partial = null,
        public ?string $warning = null,
        public ?string $source = null,
        public ?bool $from_snapshot = null,
        public ?string $as_of = null,
        public ?string $notice = null,
        public ?LiveLimitReason $live_limit_reason = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            comments: self::listOf($raw['comments'] ?? null, static fn (array $item): CommentData => CommentData::fromArray($item)),
            pagination: is_array($raw['pagination'] ?? null) ? CommentsPaginationData::fromArray($raw['pagination']) : null,
            partial: self::boolOrNull($raw['partial'] ?? null),
            warning: self::stringOrNull($raw['warning'] ?? null),
            source: self::stringOrNull($raw['source'] ?? null),
            from_snapshot: self::boolOrNull($raw['from_snapshot'] ?? null),
            as_of: self::stringOrNull($raw['as_of'] ?? null),
            notice: self::stringOrNull($raw['notice'] ?? null),
            live_limit_reason: LiveLimitReason::tryFrom(self::stringOrNull($raw['live_limit_reason'] ?? null) ?? ''),
        );
    }
}
