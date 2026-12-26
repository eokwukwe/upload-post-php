<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum TikTokMusicDateRange: string
{
    case OneDay = '1DAY';
    case SevenDays = '7DAY';
    case ThirtyDays = '30DAY';
    case NinetyDays = '90DAY';
}
