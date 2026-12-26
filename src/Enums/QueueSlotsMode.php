<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum QueueSlotsMode: string
{
    case Fixed = 'fixed';
    case Auto = 'auto';
}
