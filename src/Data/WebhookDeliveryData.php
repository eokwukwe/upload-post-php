<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Enums\WebhookDeliveryStatus;
use Softgeng\UploadPost\Enums\WebhookDeliveryTarget;

final readonly class WebhookDeliveryData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  string|null  $event  Kept as a string so new Upload-Post events are not lost
     * @param  string|null  $url  Without its query string
     * @param  list<WebhookDeliveryAttemptData>  $attempts
     * @param  array<int|string, mixed>|null  $payload  The exact body sent; in a list only with include_payload
     */
    public function __construct(
        array $raw,
        public ?string $delivery_id = null,
        public ?string $event = null,
        public ?WebhookDeliveryStatus $status = null,
        public ?WebhookDeliveryTarget $target = null,
        public ?string $profile_username = null,
        public ?string $subscription_id = null,
        public ?string $url = null,
        public ?string $request_id = null,
        public ?string $job_id = null,
        public ?string $platform = null,
        public ?bool $test = null,
        public ?int $attempt_count = null,
        public ?int $max_attempts = null,
        public ?int $last_status_code = null,
        public ?string $last_error = null,
        public ?string $next_attempt_at = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
        public ?string $delivered_at = null,
        public ?string $redelivery_of = null,
        public ?int $redelivery_count = null,
        public array $attempts = [],
        public ?array $payload = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            delivery_id: self::stringOrNull($raw['delivery_id'] ?? null),
            event: self::stringOrNull($raw['event'] ?? null),
            status: WebhookDeliveryStatus::tryFrom(self::stringOrNull($raw['status'] ?? null) ?? ''),
            target: WebhookDeliveryTarget::tryFrom(self::stringOrNull($raw['target'] ?? null) ?? ''),
            profile_username: self::stringOrNull($raw['profile_username'] ?? null),
            subscription_id: self::stringOrNull($raw['subscription_id'] ?? null),
            url: self::stringOrNull($raw['url'] ?? null),
            request_id: self::stringOrNull($raw['request_id'] ?? null),
            job_id: self::stringOrNull($raw['job_id'] ?? null),
            platform: self::stringOrNull($raw['platform'] ?? null),
            test: self::boolOrNull($raw['test'] ?? null),
            attempt_count: self::intOrNull($raw['attempt_count'] ?? null),
            max_attempts: self::intOrNull($raw['max_attempts'] ?? null),
            last_status_code: self::intOrNull($raw['last_status_code'] ?? null),
            last_error: self::stringOrNull($raw['last_error'] ?? null),
            next_attempt_at: self::stringOrNull($raw['next_attempt_at'] ?? null),
            created_at: self::stringOrNull($raw['created_at'] ?? null),
            updated_at: self::stringOrNull($raw['updated_at'] ?? null),
            delivered_at: self::stringOrNull($raw['delivered_at'] ?? null),
            redelivery_of: self::stringOrNull($raw['redelivery_of'] ?? null),
            redelivery_count: self::intOrNull($raw['redelivery_count'] ?? null),
            attempts: self::listOf($raw['attempts'] ?? null, WebhookDeliveryAttemptData::fromArray(...)),
            payload: is_array($raw['payload'] ?? null) ? $raw['payload'] : null,
        );
    }
}
