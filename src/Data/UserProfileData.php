<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class UserProfileData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  string|null  $display_name  The profile's dashboard label; null when it has none
     */
    public function __construct(
        array $raw,
        public ?string $username = null,
        public ?string $display_name = null,
        public ?string $created_at = null,
        public SocialAccounts $social_accounts = new SocialAccounts,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            username: self::stringOrNull($raw['username'] ?? null),
            display_name: self::stringOrNull($raw['display_name'] ?? null),
            created_at: self::stringOrNull($raw['created_at'] ?? null),
            social_accounts: SocialAccounts::fromArray(self::arrayOrEmpty($raw['social_accounts'] ?? null)),
        );
    }
}
