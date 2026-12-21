<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\ResourceData;
use Softgeng\UploadPost\Support\Arr;

readonly class ResourceListResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<ResourceData>  $items
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public array $items = [],
    ) {
        parent::__construct($raw);
    }

    /**
     * @param  array<string, mixed>  $raw
     */
    public static function fromArray(array $raw, string $itemsKey = 'data'): self
    {
        return new self(
            $raw,
            self::boolOrNull(Arr::get($raw, 'success')),
            self::resourcesFrom(Arr::get($raw, $itemsKey) ?? Arr::get($raw, 'data') ?? Arr::get($raw, 'items')),
        );
    }
}
