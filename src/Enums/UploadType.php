<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum UploadType
{
    case Video;
    case Photos;
    case Text;
    case Document;
}
