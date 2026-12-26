<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class QueueSlotPostData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<string>  $platforms
     */
    public function __construct(
        array $raw,
        public ?string $job_id = null,
        public ?string $title = null,
        public array $platforms = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            job_id: self::stringOrNull($raw['job_id'] ?? null),
            title: self::stringOrNull($raw['title'] ?? null),
            platforms: self::stringsOf($raw['platforms'] ?? null),
        );
    }
}
