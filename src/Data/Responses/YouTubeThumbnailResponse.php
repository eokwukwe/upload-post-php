<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\YouTubeThumbnailData;
use Softgeng\UploadPost\Support\Arr;

final readonly class YouTubeThumbnailResponse extends ApiResponse
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $video_id = null,
        public ?int $width = null,
        public ?int $height = null,
        /** @var array<string, YouTubeThumbnailData> */
        public array $thumbnails = [],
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
            self::intOrNull(Arr::get($raw, 'width')),
            self::intOrNull(Arr::get($raw, 'height')),
            self::thumbnailsFrom(Arr::get($raw, 'thumbnails')),
        );
    }

    /** @return array<string, YouTubeThumbnailData> */
    private static function thumbnailsFrom(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        $thumbnails = [];
        foreach ($value as $name => $thumbnail) {
            if (is_string($name) && is_array($thumbnail)) {
                $thumbnails[$name] = YouTubeThumbnailData::fromArray($thumbnail);
            }
        }

        return $thumbnails;
    }
}
