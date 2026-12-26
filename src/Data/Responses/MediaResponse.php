<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\MediaData;
use Softgeng\UploadPost\Data\MediaPaginationData;
use Softgeng\UploadPost\Enums\LiveLimitReason;

final readonly class MediaResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<MediaData>  $media
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public array $media = [],
        public ?MediaPaginationData $pagination = null,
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
            media: self::listOf($raw['media'] ?? null, static fn (array $item): MediaData => MediaData::fromArray($item)),
            pagination: is_array($raw['pagination'] ?? null) ? MediaPaginationData::fromArray($raw['pagination']) : null,
            from_snapshot: self::boolOrNull($raw['from_snapshot'] ?? null),
            as_of: self::stringOrNull($raw['as_of'] ?? null),
            notice: self::stringOrNull($raw['notice'] ?? null),
            live_limit_reason: LiveLimitReason::tryFrom(self::stringOrNull($raw['live_limit_reason'] ?? null) ?? ''),
        );
    }
}
