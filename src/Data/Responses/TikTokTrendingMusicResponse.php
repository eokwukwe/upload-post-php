<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\TikTokMusicTrackData;
use Softgeng\UploadPost\Enums\TikTokMusicDateRange;

final readonly class TikTokTrendingMusicResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<TikTokMusicTrackData>  $tracks
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $genre = null,
        public ?string $country_code = null,
        public ?TikTokMusicDateRange $date_range = null,
        public array $tracks = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            genre: self::stringOrNull($raw['genre'] ?? null),
            country_code: self::stringOrNull($raw['country_code'] ?? null),
            date_range: TikTokMusicDateRange::tryFrom(self::stringOrNull($raw['date_range'] ?? null) ?? ''),
            tracks: self::listOf($raw['tracks'] ?? null, static fn (array $track): TikTokMusicTrackData => TikTokMusicTrackData::fromArray($track)),
        );
    }
}
