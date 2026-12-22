<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class SocialAccountData extends ResponseData
{
    /** @param list<string>|null $capabilities */
    public function __construct(
        array $raw,
        public ?string $username = null,
        public ?string $handle = null,
        public ?string $display_name = null,
        public ?string $social_images = null,
        public ?bool $reauth_required = null,
        public ?array $capabilities = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $capabilities = $raw['capabilities'] ?? null;

        return new self(
            $raw,
            self::stringOrNull($raw['username'] ?? null),
            self::stringOrNull($raw['handle'] ?? null),
            self::stringOrNull($raw['display_name'] ?? null),
            self::stringOrNull($raw['social_images'] ?? null),
            self::boolOrNull($raw['reauth_required'] ?? null),
            is_array($capabilities) ? array_values(array_filter($capabilities, is_string(...))) : null,
        );
    }
}
