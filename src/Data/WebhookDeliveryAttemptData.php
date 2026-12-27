<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class WebhookDeliveryAttemptData extends ResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  string|null  $error  A short label such as timeout when there was no HTTP answer
     */
    public function __construct(
        array $raw,
        public ?int $attempt = null,
        public ?string $at = null,
        public ?bool $ok = null,
        public ?int $status_code = null,
        public ?string $error = null,
        public ?int $duration_ms = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            attempt: self::intOrNull($raw['attempt'] ?? null),
            at: self::stringOrNull($raw['at'] ?? null),
            ok: self::boolOrNull($raw['ok'] ?? null),
            status_code: self::intOrNull($raw['status_code'] ?? null),
            error: self::stringOrNull($raw['error'] ?? null),
            duration_ms: self::intOrNull($raw['duration_ms'] ?? null),
        );
    }
}
