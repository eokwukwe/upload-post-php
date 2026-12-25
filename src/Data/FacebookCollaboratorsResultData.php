<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

final readonly class FacebookCollaboratorsResultData extends ResponseData
{
    /**
     * The API does not document the entry shape of either list.
     *
     * @param  array<string, mixed>  $raw
     * @param  array<int|string, mixed>  $invited
     * @param  array<int|string, mixed>  $failed
     */
    public function __construct(
        array $raw,
        public array $invited = [],
        public array $failed = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::arrayOrEmpty($raw['invited'] ?? null),
            self::arrayOrEmpty($raw['failed'] ?? null),
        );
    }
}
