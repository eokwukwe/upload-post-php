<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

/**
 * What one network contributed to the automatic slots; the docs leave both values open.
 */
final readonly class QueueAutoSlotsPlatformData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?string $source = null,
        public ?string $confidence = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            source: self::stringOrNull($raw['source'] ?? null),
            confidence: self::stringOrNull($raw['confidence'] ?? null),
        );
    }
}
