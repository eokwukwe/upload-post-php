<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Enums\MediaType;

final readonly class MediaData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<MediaChildData>  $children  Instagram carousel items, in order
     */
    public function __construct(
        array $raw,
        public ?string $id = null,
        public ?string $caption = null,
        public ?MediaType $media_type = null,
        public ?string $media_url = null,
        public ?string $permalink = null,
        public ?string $timestamp = null,
        public ?string $thumbnail_url = null,
        public array $children = [],
        public ?ThreadsMediaData $threads = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::stringOrNull($raw['id'] ?? null),
            self::stringOrNull($raw['caption'] ?? null),
            MediaType::tryFrom(self::stringOrNull($raw['media_type'] ?? null) ?? ''),
            self::stringOrNull($raw['media_url'] ?? null),
            self::stringOrNull($raw['permalink'] ?? null),
            self::stringOrNull($raw['timestamp'] ?? null),
            self::stringOrNull($raw['thumbnail_url'] ?? null),
            self::listOf($raw['children'] ?? null, static fn (array $item): MediaChildData => MediaChildData::fromArray($item)),
            is_array($raw['threads'] ?? null) ? ThreadsMediaData::fromArray($raw['threads']) : null,
        );
    }
}
