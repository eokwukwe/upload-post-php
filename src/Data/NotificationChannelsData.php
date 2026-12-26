<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class NotificationChannelsData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?bool $webhook = null,
        public ?bool $telegram = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            webhook: self::boolOrNull($raw['webhook'] ?? null),
            telegram: self::boolOrNull($raw['telegram'] ?? null),
        );
    }
}
