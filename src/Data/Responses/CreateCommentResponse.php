<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\CreateCommentResultData;

final readonly class CreateCommentResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<string>  $warnings  X only, when links were removed from the reply
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $id = null,
        public ?string $message = null,
        public ?string $platform = null,
        public ?CreateCommentResultData $result = null,
        public array $warnings = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::boolOrNull($raw['success'] ?? null),
            self::stringOrNull($raw['id'] ?? null),
            self::stringOrNull($raw['message'] ?? null),
            self::stringOrNull($raw['platform'] ?? null),
            is_array($raw['result'] ?? null) ? CreateCommentResultData::fromArray($raw['result']) : null,
            self::stringsOf($raw['warnings'] ?? null),
        );
    }
}
