<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class FacebookPageData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?string $id = null,
        public ?string $name = null,
        public ?string $picture = null,
        public ?string $account_id = null,
        public ?int $followers = null,
        public ?int $likes = null,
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
            followers: self::intOrNull($raw['followers'] ?? null),
            likes: self::intOrNull($raw['likes'] ?? null),
        );
    }
}
