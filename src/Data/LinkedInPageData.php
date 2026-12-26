<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class LinkedInPageData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?string $id = null,
        public ?string $name = null,
        public ?string $picture = null,
        public ?string $account_id = null,
        public ?string $vanityName = null,
        public ?int $followers = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            id: self::stringOrNull($raw['id'] ?? null),
            name: self::stringOrNull($raw['name'] ?? null),
            picture: self::stringOrNull($raw['picture'] ?? null),
            account_id: self::stringOrNull($raw['account_id'] ?? null),
            vanityName: self::stringOrNull($raw['vanityName'] ?? null),
            followers: self::intOrNull($raw['followers'] ?? null),
        );
    }
}
