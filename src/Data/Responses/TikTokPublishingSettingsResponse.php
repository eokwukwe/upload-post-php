<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Enums\TikTokPrivacyLevel;
use Softgeng\UploadPost\Support\Arr;

final readonly class TikTokPublishingSettingsResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<TikTokPrivacyLevel>  $privacy_level_options  Only the levels this SDK knows; `raw` keeps every value
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public array $privacy_level_options = [],
        public ?int $max_video_post_duration_sec = null,
        public ?bool $comment_disabled = null,
        public ?bool $duet_disabled = null,
        public ?bool $stitch_disabled = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::boolOrNull(Arr::get($raw, 'success')),
            array_values(array_filter(array_map(TikTokPrivacyLevel::tryFrom(...), self::stringsOf(Arr::get($raw, 'privacy_level_options'))))),
            self::intOrNull(Arr::get($raw, 'max_video_post_duration_sec')),
            self::boolOrNull(Arr::get($raw, 'comment_disabled')),
            self::boolOrNull(Arr::get($raw, 'duet_disabled')),
            self::boolOrNull(Arr::get($raw, 'stitch_disabled')),
        );
    }
}
