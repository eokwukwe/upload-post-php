<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\WebhookDeliveryData;

final readonly class WebhookDeliveryResponse extends ApiResponse
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?WebhookDeliveryData $delivery = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            delivery: is_array($raw['delivery'] ?? null) ? WebhookDeliveryData::fromArray($raw['delivery']) : null,
        );
    }
}
