<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\Analytics\ProfileAnalyticsPlatforms;
use Softgeng\UploadPost\Support\Arr;

final readonly class AnalyticsResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ProfileAnalyticsPlatforms $data = new ProfileAnalyticsPlatforms,
    ) {
        parent::__construct($raw);
    }

    /**
     * @param  array<string, mixed>  $raw
     */
    public static function fromArray(array $raw): self
    {
        $data = Arr::get($raw, 'data');

        return new self(
            $raw,
            self::boolOrNull(Arr::get($raw, 'success')),
            ProfileAnalyticsPlatforms::fromArray(is_array($data) ? $data : $raw),
        );
    }
}
