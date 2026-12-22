<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\Analytics\PostAnalyticsPlatforms;
use Softgeng\UploadPost\Data\PostAnalyticsPostData;
use Softgeng\UploadPost\Support\Arr;

final readonly class PostAnalyticsResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?PostAnalyticsPostData $post = null,
        public PostAnalyticsPlatforms $platforms = new PostAnalyticsPlatforms,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $post = Arr::get($raw, 'post');

        return new self(
            $raw,
            self::boolOrNull(Arr::get($raw, 'success')),
            is_array($post) ? PostAnalyticsPostData::fromArray($post) : null,
            PostAnalyticsPlatforms::fromArray(self::arrayOrEmpty($raw['platforms'] ?? null)),
        );
    }
}
