<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum HistoryMediaType: string
{
    case Video = 'video';
    case Photo = 'photo';
    case Text = 'text';
}
