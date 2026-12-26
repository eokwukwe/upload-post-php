<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum PostSource: string
{
    case Organic = 'organic';
    case ApiUploaded = 'api_uploaded';
}
