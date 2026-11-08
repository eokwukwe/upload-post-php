<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\ResourceData;
use Softgeng\UploadPost\Support\Arr;

final readonly class PinterestBoardSectionsResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<ResourceData>  $sections
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $board_id = null,
        public array $sections = [],
        public ?string $profile = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::boolOrNull(Arr::get($raw, 'success')),
            self::stringOrNull(Arr::get($raw, 'board_id')),
            self::resourcesFrom(Arr::get($raw, 'sections')),
            self::stringOrNull(Arr::get($raw, 'profile')),
        );
    }
}
