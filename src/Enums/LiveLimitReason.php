<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum LiveLimitReason: string
{
    case Budget = 'budget';
    case Unpaid = 'unpaid';
    case Emergency = 'emergency';
}
