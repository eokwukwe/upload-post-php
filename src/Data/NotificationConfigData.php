<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\WebhookEvent;

final readonly class NotificationConfigData
{
    use InteractsWithData;

    /** @var array<string, bool> */
    public array $channels;

    /** @var array<string, bool> */
    public array $webhook_events;

    /**
     * @param  array<string, bool|null>  $channels  Channel name (webhook, telegram, ...) => on or off; a missing channel is left as is
     * @param  array<int|string, mixed>  $webhook_events
     */
    public function __construct(
        array $channels = [],
        public ?string $webhook_url = null,
        array $webhook_events = [],
        public ?string $telegram_chat_id = null,
    ) {
        $this->channels = $this->channelsFrom($channels);
        $this->webhook_events = $this->webhookEventsFrom($webhook_events);
    }

    /**
     * @param  array<int|string, mixed>  $events
     */
    public static function webhook(string $webhook_url, array $events = []): self
    {
        if (trim($webhook_url) === '') {
            throw new InvalidArgumentException('webhook_url is required.');
        }

        return new self(
            channels: ['webhook' => true],
            webhook_url: $webhook_url,
            webhook_events: $events,
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $data = self::input($data);

        $channels = $data['channels'] ?? [];
        if (! is_array($channels)) {
            throw new InvalidArgumentException('channels must be an array.');
        }

        $events = $data['webhook_events'] ?? [];
        if (! is_array($events)) {
            throw new InvalidArgumentException('webhook_events must be an array.');
        }

        return new self(
            channels: $channels,
            webhook_url: self::requestString($data['webhook_url'] ?? null, 'webhook_url'),
            webhook_events: $events,
            telegram_chat_id: self::requestString($data['telegram_chat_id'] ?? null, 'telegram_chat_id'),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'channels' => $this->channels,
            'webhook_url' => $this->webhook_url,
            'webhook_events' => $this->webhook_events,
            'telegram_chat_id' => $this->telegram_chat_id,
        ]);
    }

    /**
     * @param  array<array-key, mixed>  $channels
     * @return array<string, bool>
     */
    private function channelsFrom(array $channels): array
    {
        $result = [];

        foreach ($channels as $channel => $enabled) {
            // Any name is allowed so new Upload-Post channels work without an SDK release.
            if (! is_string($channel) || trim($channel) === '') {
                throw new InvalidArgumentException('channels must be keyed by channel name.');
            }

            $value = self::requestBool($enabled, "channels.{$channel}");
            if ($value !== null) {
                $result[$channel] = $value;
            }
        }

        return $result;
    }

    /**
     * Accepts a map of event => enabled, or a list of events to enable.
     *
     * @param  array<int|string, mixed>  $events
     * @return array<string, bool>
     */
    private function webhookEventsFrom(array $events): array
    {
        $webhookEvents = [];

        foreach ($events as $event => $enabled) {
            if (is_int($event)) {
                [$event, $enabled] = [$enabled instanceof WebhookEvent ? $enabled->value : $enabled, true];
            }

            // Any name is allowed so new Upload-Post events work without an SDK release.
            if (! is_string($event) || trim($event) === '') {
                throw new InvalidArgumentException('webhook_events must contain event names or WebhookEvent values.');
            }

            $value = self::requestBool($enabled, "webhook_events.{$event}");
            if ($value !== null) {
                $webhookEvents[$event] = $value;
            }
        }

        return $webhookEvents;
    }
}
