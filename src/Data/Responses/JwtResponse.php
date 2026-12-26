<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

final readonly class JwtResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  string|null  $access_url  The connect-page link to send the user to
     * @param  string|null  $duration  How long the link stays valid, such as "48h"
     * @param  bool|null  $settings_preserved  True when the request used preserve_settings
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $access_url = null,
        public ?string $duration = null,
        public ?bool $settings_preserved = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            access_url: self::stringOrNull($raw['access_url'] ?? null),
            duration: self::stringOrNull($raw['duration'] ?? null),
            settings_preserved: self::boolOrNull($raw['settings_preserved'] ?? null),
        );
    }
}
