<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum TotalImpressionsPeriod: string
{
    case LastDay = 'last_day';
    case LastWeek = 'last_week';
    case LastMonth = 'last_month';
    case Last3Months = 'last_3months';
    case LastYear = 'last_year';
}
