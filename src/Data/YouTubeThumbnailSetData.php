<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class YouTubeThumbnailSetData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?YouTubeThumbnailData $default = null,
        public ?YouTubeThumbnailData $high = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            is_array($raw['default'] ?? null) ? YouTubeThumbnailData::fromArray($raw['default']) : null,
            is_array($raw['high'] ?? null) ? YouTubeThumbnailData::fromArray($raw['high']) : null,
        );
    }
}
