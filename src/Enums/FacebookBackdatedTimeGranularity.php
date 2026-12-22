<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum FacebookBackdatedTimeGranularity: string
{
    case Year = 'year';
    case Month = 'month';
    case Day = 'day';
    case Hour = 'hour';
    case Minute = 'minute';
}
