<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Enums\MediaType;

/** One image or video of an Instagram carousel. */
final readonly class MediaChildData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?string $id = null,
        public ?MediaType $media_type = null,
        public ?string $media_url = null,
        public ?string $thumbnail_url = null,
        public ?string $timestamp = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::stringOrNull($raw['id'] ?? null),
            MediaType::tryFrom(self::stringOrNull($raw['media_type'] ?? null) ?? ''),
            self::stringOrNull($raw['media_url'] ?? null),
            self::stringOrNull($raw['thumbnail_url'] ?? null),
            self::stringOrNull($raw['timestamp'] ?? null),
        );
    }
}
