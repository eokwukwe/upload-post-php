<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

use Softgeng\UploadPost\Data\HistoryItemData;
use Softgeng\UploadPost\Data\QueueSlotData;
use Softgeng\UploadPost\Data\ResourceData;
use Softgeng\UploadPost\Data\ResponseData;
use Softgeng\UploadPost\Data\ResponseItem;
use Softgeng\UploadPost\Data\ScheduledPostData;
use Softgeng\UploadPost\Data\UserProfileData;

abstract readonly class ApiResponse extends ResponseData
{
    /**
     * @return list<ResponseItem>
     */
    protected static function itemsFrom(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        return array_values(array_map(
            static fn (mixed $item): ResponseItem => ResponseItem::fromArray(is_array($item) ? $item : ['value' => $item]),
            $value,
        ));
    }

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

    /** @return list<UserProfileData> */
    protected static function userProfilesFrom(mixed $value): array
    {
        return self::listOf($value, static fn (array $item): UserProfileData => UserProfileData::fromArray($item));
    }

    /** @return list<ResourceData> */
    protected static function resourcesFrom(mixed $value): array
    {
        return self::listOf($value, static fn (array $item): ResourceData => ResourceData::fromArray($item));
    }

    /** @return list<QueueSlotData> */
    protected static function queueSlotsFrom(mixed $value): array
    {
        return self::listOf($value, static fn (array $item): QueueSlotData => QueueSlotData::fromArray($item));
    }
}
