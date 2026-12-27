<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\WebhookDeliveryStatus;
use Softgeng\UploadPost\Enums\WebhookEvent;

final readonly class WebhookDeliveriesQueryData
{
    use InteractsWithData;

    /**
     * @param  WebhookEvent|string|null  $event  Any event name is sent, so new events work without an SDK release
     * @param  int|null  $limit  Page size, 1-100
     * @param  int|null  $page  Page number, 1-50
     * @param  bool|null  $include_payload  Adds each delivery's payload to the list
     */
    public function __construct(
        public WebhookEvent|string|null $event = null,
        public ?WebhookDeliveryStatus $status = null,
        public ?string $request_id = null,
        public ?string $job_id = null,
        public ?string $profile_username = null,
        public ?string $subscription_id = null,
        public ?int $limit = null,
        public ?int $page = null,
        public ?bool $include_payload = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        $data = self::input($data);

        return new self(
            event: self::requestString(self::enumValue($data['event'] ?? null), 'event'),
            status: self::requestEnum($data['status'] ?? null, 'status', WebhookDeliveryStatus::class),
            request_id: self::requestString($data['request_id'] ?? null, 'request_id'),
            job_id: self::requestString($data['job_id'] ?? null, 'job_id'),
            profile_username: self::requestString($data['profile_username'] ?? null, 'profile_username'),
            subscription_id: self::requestString($data['subscription_id'] ?? null, 'subscription_id'),
            limit: self::requestInt($data['limit'] ?? null, 'limit'),
            page: self::requestInt($data['page'] ?? null, 'page'),
            include_payload: self::requestBool($data['include_payload'] ?? null, 'include_payload'),
        );
    }

    /** @return array<string, string|int|bool> */
    public function toQuery(): array
    {
        return array_filter([
            'event' => self::enumValue($this->event),
            'status' => $this->status?->value,
            'request_id' => $this->request_id,
            'job_id' => $this->job_id,
            'profile_username' => $this->profile_username,
            'subscription_id' => $this->subscription_id,
            'limit' => $this->limit,
            'page' => $this->page,
            'include_payload' => $this->include_payload,
        ], static fn (mixed $value): bool => $value !== null && (! is_string($value) || trim($value) !== ''));
    }
}
