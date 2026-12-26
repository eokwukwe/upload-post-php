<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\FacebookPageData;

/**
 * The profile's available Pages and its pinned Page; the selected fields are null when nothing is pinned.
 */
final readonly class FacebookPageSelectionResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<FacebookPageData>  $pages
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public array $pages = [],
        public ?string $selected_page_id = null,
        public ?string $selected_page_name = null,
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
            selected_page_id: self::stringOrNull($raw['selected_page_id'] ?? null),
            selected_page_name: self::stringOrNull($raw['selected_page_name'] ?? null),
        );
    }
}
