<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\HistoryItemData;
use Softgeng\UploadPost\Data\ResponseData;
use Softgeng\UploadPost\Data\ScheduledPostData;

abstract readonly class ApiResponse extends ResponseData
{
    /** @return list<HistoryItemData> */
    protected static function historyFrom(mixed $value): array
    {
        return self::listOf($value, static fn (array $item): HistoryItemData => HistoryItemData::fromArray($item));
    }

    /** @return list<ScheduledPostData> */
    protected static function scheduledPostsFrom(mixed $value): array
    {
        return self::listOf($value, static fn (array $item): ScheduledPostData => ScheduledPostData::fromArray($item));
    }
}
