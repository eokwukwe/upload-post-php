<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum Platform: string
{
    case TikTok = 'tiktok';
    case Instagram = 'instagram';
    case YouTube = 'youtube';
    case LinkedIn = 'linkedin';
    case Facebook = 'facebook';
    case Threads = 'threads';
    case Telegram = 'telegram';
    case X = 'x';
}
