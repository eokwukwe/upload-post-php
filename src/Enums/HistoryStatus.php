<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum HistoryStatus: string
{
    case Success = 'success';
    case Failed = 'failed';
}
