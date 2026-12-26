<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\FacebookPageData;

final readonly class FacebookPagesResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  bool|null  $page_pin_required  True when a limited team member gets no Pages until one is pinned to the profile
     * @param  list<FacebookPageData>  $pages
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public array $pages = [],
        public ?bool $page_pin_required = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            pages: self::listOf($raw['pages'] ?? null, static fn (array $page): FacebookPageData => FacebookPageData::fromArray($page)),
            page_pin_required: self::boolOrNull($raw['page_pin_required'] ?? null),
        );
    }
}
