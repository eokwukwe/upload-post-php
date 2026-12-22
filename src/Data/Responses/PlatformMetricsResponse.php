<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\Analytics\PlatformMetricsPlatforms;

final readonly class PlatformMetricsResponse extends ApiResponse
{
    /**
     * @param  array<array-key, mixed>  $raw
     */
    public function __construct(array $raw, public PlatformMetricsPlatforms $platforms = new PlatformMetricsPlatforms)
    {
        parent::__construct($raw);
    }

    /** @param array<array-key, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self($raw, PlatformMetricsPlatforms::fromArray($raw));
    }
}
