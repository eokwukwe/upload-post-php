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
    public array $webhook_events;

    /**
     * @param  array<int|string, mixed>  $webhook_events
     */
    public function __construct(
        public ?bool $webhook = null,
        public ?string $webhook_url = null,
        array $webhook_events = [],
        public ?bool $telegram = null,
        public ?string $telegram_chat_id = null,
    ) {
        $this->webhook_events = $this->webhookEventsFrom($webhook_events);
    }

    /**
     * @param  array<int|string, mixed>  $events
     */
    public static function webhook(string $webhook_url, array $events = []): self
    {
        return new self(
            webhook: true,
            webhook_url: $webhook_url,
            webhook_events: $events,
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);

        $events = $data['webhook_events'] ?? [];
        if (! is_array($events)) {
            throw new InvalidArgumentException('webhook_events must be an array.');
        }

        return new self(
            webhook: self::requestBool($data['webhook'] ?? null, 'webhook'),
            webhook_url: self::requestString($data['webhook_url'] ?? null, 'webhook_url'),
            webhook_events: $events,
            telegram: self::requestBool($data['telegram'] ?? null, 'telegram'),
            telegram_chat_id: self::requestString($data['telegram_chat_id'] ?? null, 'telegram_chat_id'),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'channels' => self::withoutBlankValues(['webhook' => $this->webhook, 'telegram' => $this->telegram]),
            'webhook_url' => $this->webhook_url,
            'webhook_events' => $this->webhook_events,
            'telegram_chat_id' => $this->telegram_chat_id,
        ]);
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
