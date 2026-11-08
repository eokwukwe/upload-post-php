<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\GoogleBusinessReviewData;
use Softgeng\UploadPost\Support\Arr;

final readonly class GoogleBusinessReviewsResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<GoogleBusinessReviewData>  $reviews
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public array $reviews = [],
        public ?float $average_rating = null,
        public ?int $total_review_count = null,
        public ?string $next_page_token = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::boolOrNull(Arr::get($raw, 'success')),
            self::reviewsFrom(Arr::get($raw, 'reviews')),
            is_numeric(Arr::get($raw, 'averageRating') ?? Arr::get($raw, 'average_rating')) ? (float) (Arr::get($raw, 'averageRating') ?? Arr::get($raw, 'average_rating')) : null,
            self::intOrNull(Arr::get($raw, 'totalReviewCount') ?? Arr::get($raw, 'total_review_count')),
            self::stringOrNull(Arr::get($raw, 'nextPageToken') ?? Arr::get($raw, 'next_page_token')),
        );
    }

    /** @return list<GoogleBusinessReviewData> */
    private static function reviewsFrom(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        return array_values(array_map(
            static fn (mixed $review): GoogleBusinessReviewData => GoogleBusinessReviewData::fromArray(is_array($review) ? $review : []),
            $value,
        ));
    }
}
