<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

final readonly class ProfileWebhookResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  array<string, bool>|null  $webhook_events  Null when the profile webhook receives every event
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $profile_username = null,
        public ?string $webhook_url = null,
        public ?array $webhook_events = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $events = $raw['webhook_events'] ?? null;

        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            profile_username: self::stringOrNull($raw['profile_username'] ?? null),
            webhook_url: self::stringOrNull($raw['webhook_url'] ?? null),
            webhook_events: is_array($events) ? array_filter(
                $events,
                static fn (mixed $enabled, mixed $event): bool => is_string($event) && is_bool($enabled),
                ARRAY_FILTER_USE_BOTH,
            ) : null,
        );
    }
}
