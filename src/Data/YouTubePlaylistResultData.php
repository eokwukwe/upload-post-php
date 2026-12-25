<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class YouTubePlaylistResultData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $playlist_id = null,
        public ?string $playlist_item_id = null,
        public ?string $error = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::boolOrNull($raw['success'] ?? null),
            self::stringOrNull($raw['playlist_id'] ?? null),
            self::stringOrNull($raw['playlist_item_id'] ?? null),
            self::stringOrNull($raw['error'] ?? null),
        );
    }
}
