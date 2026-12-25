<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class YouTubeSubtitleResultData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?string $language = null,
        public ?bool $success = null,
        public ?string $caption_id = null,
        public ?string $error = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::stringOrNull($raw['language'] ?? null),
            self::boolOrNull($raw['success'] ?? null),
            self::stringOrNull($raw['caption_id'] ?? null),
            self::stringOrNull($raw['error'] ?? null),
        );
    }
}
