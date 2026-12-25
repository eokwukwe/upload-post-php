<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\YouTubeThumbnailSetData;
use Softgeng\UploadPost\Support\Arr;

final readonly class YouTubeThumbnailResponse extends ApiResponse
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $video_id = null,
        public ?bool $pending = null,
        public ?string $message = null,
        public ?int $width = null,
        public ?int $height = null,
        public ?YouTubeThumbnailSetData $thumbnails = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::boolOrNull(Arr::get($raw, 'success')),
            self::stringOrNull(Arr::get($raw, 'video_id')),
            self::boolOrNull($raw['pending'] ?? null),
            self::stringOrNull($raw['message'] ?? null),
            self::intOrNull(Arr::get($raw, 'width')),
            self::intOrNull(Arr::get($raw, 'height')),
            is_array($raw['thumbnails'] ?? null) ? YouTubeThumbnailSetData::fromArray($raw['thumbnails']) : null,
        );
    }
}
