<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class NotificationConfigResponseData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  array<string, bool>  $webhook_events  Keyed by WebhookEvent values
     */
    public function __construct(
        array $raw,
        public ?NotificationChannelsData $channels = null,
        public ?string $webhook_url = null,
        public ?string $webhook_secret = null,
        public array $webhook_events = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $channels = $raw['channels'] ?? null;

        return new self(
            $raw,
            channels: is_array($channels) ? NotificationChannelsData::fromArray($channels) : null,
            webhook_url: self::stringOrNull($raw['webhook_url'] ?? null),
            webhook_secret: self::stringOrNull($raw['webhook_secret'] ?? null),
            webhook_events: array_filter(
                self::arrayOrEmpty($raw['webhook_events'] ?? null),
                static fn (mixed $enabled, mixed $event): bool => is_string($event) && is_bool($enabled),
                ARRAY_FILTER_USE_BOTH,
            ),
        );
    }
}
