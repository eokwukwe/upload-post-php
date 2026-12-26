<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum MetricType: string
{
    case Reach = 'reach';
    case Views = 'views';
    case Impressions = 'impressions';
}
