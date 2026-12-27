<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\WebhookDeliveryData;

final readonly class WebhookDeliveriesResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<WebhookDeliveryData>  $deliveries  Newest first
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?int $page = null,
        public ?int $limit = null,
        public ?int $total = null,
        public ?bool $has_more = null,
        public ?int $retention_days = null,
        public array $deliveries = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            page: self::intOrNull($raw['page'] ?? null),
            limit: self::intOrNull($raw['limit'] ?? null),
            total: self::intOrNull($raw['total'] ?? null),
            has_more: self::boolOrNull($raw['has_more'] ?? null),
            retention_days: self::intOrNull($raw['retention_days'] ?? null),
            deliveries: self::listOf($raw['deliveries'] ?? null, WebhookDeliveryData::fromArray(...)),
        );
    }
}
