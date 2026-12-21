<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Support\Arr;

final readonly class YouTubeThumbnailData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?string $url = null,
        public ?int $width = null,
        public ?int $height = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::stringOrNull(Arr::get($raw, 'url')),
            self::intOrNull(Arr::get($raw, 'width')),
            self::intOrNull(Arr::get($raw, 'height')),
        );
    }
}
