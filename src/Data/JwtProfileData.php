<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

/**
 * The profile behind a connect-page token, as validateJwt() returns it.
 */
final readonly class JwtProfileData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  array<array-key, string>  $ui_labels  Connect-page text overrides stored on the profile
     * @param  bool|null  $client_approval  Present only while post approval is on
     */
    public function __construct(
        array $raw,
        public ?string $username = null,
        public SocialAccounts $social_accounts = new SocialAccounts,
        public array $ui_labels = [],
        public ?bool $client_approval = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            username: self::stringOrNull($raw['username'] ?? null),
            social_accounts: SocialAccounts::fromArray(self::arrayOrEmpty($raw['social_accounts'] ?? null)),
            // PHP turns digit-only keys into integers, so only the values are checked.
            ui_labels: array_filter(self::arrayOrEmpty($raw['ui_labels'] ?? null), is_string(...)),
            client_approval: self::boolOrNull($raw['client_approval'] ?? null),
        );
    }
}
