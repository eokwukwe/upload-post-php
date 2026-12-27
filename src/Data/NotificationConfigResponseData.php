<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class NotificationConfigResponseData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  array<string, bool>  $channels  Channel name (webhook, telegram, slack, whatsapp...) => on or off
     * @param  array<string, bool>  $webhook_events  Keyed by WebhookEvent values
     */
    public function __construct(
        array $raw,
        public array $channels = [],
        public ?string $webhook_url = null,
        public ?string $webhook_secret = null,
        public array $webhook_events = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            channels: self::switches($raw['channels'] ?? null),
            webhook_url: self::stringOrNull($raw['webhook_url'] ?? null),
            webhook_secret: self::stringOrNull($raw['webhook_secret'] ?? null),
            webhook_events: self::switches($raw['webhook_events'] ?? null),
        );
    }

    /** @return array<string, bool> */
    private static function switches(mixed $value): array
    {
        return array_filter(
            self::arrayOrEmpty($value),
            static fn (mixed $enabled, mixed $name): bool => is_string($name) && is_bool($enabled),
            ARRAY_FILTER_USE_BOTH,
        );
    }
}
