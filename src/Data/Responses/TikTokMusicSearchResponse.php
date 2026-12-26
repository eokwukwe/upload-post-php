<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\TikTokMusicCatalogData;
use Softgeng\UploadPost\Data\TikTokMusicTrackData;
use Softgeng\UploadPost\Enums\TikTokMusicDateRange;

final readonly class TikTokMusicSearchResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<TikTokMusicTrackData>  $tracks
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $query = null,
        public ?string $genre = null,
        public ?string $country_code = null,
        public ?TikTokMusicDateRange $date_range = null,
        public ?int $limit = null,
        public ?int $total = null,
        public array $tracks = [],
        public ?TikTokMusicCatalogData $catalog = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $catalog = $raw['catalog'] ?? null;

        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            query: self::stringOrNull($raw['query'] ?? null),
            genre: self::stringOrNull($raw['genre'] ?? null),
            country_code: self::stringOrNull($raw['country_code'] ?? null),
            date_range: TikTokMusicDateRange::tryFrom(self::stringOrNull($raw['date_range'] ?? null) ?? ''),
            limit: self::intOrNull($raw['limit'] ?? null),
            total: self::intOrNull($raw['total'] ?? null),
            tracks: self::listOf($raw['tracks'] ?? null, static fn (array $track): TikTokMusicTrackData => TikTokMusicTrackData::fromArray($track)),
            catalog: is_array($catalog) ? TikTokMusicCatalogData::fromArray($catalog) : null,
        );
    }
}
