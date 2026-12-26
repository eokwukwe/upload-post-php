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
     * @param  array<string, string>  $ui_labels  Connect-page text overrides stored on the profile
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
            ui_labels: array_filter(
                self::arrayOrEmpty($raw['ui_labels'] ?? null),
                static fn (mixed $label, mixed $key): bool => is_string($key) && is_string($label),
                ARRAY_FILTER_USE_BOTH,
            ),
            client_approval: self::boolOrNull($raw['client_approval'] ?? null),
        );
    }
}
