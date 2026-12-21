<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum YouTubePrivacyStatus: string
{
    case Public = 'public';
    case Unlisted = 'unlisted';
    case Private = 'private';
}
