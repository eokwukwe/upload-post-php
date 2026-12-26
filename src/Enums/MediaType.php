<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum MediaType: string
{
    case Image = 'IMAGE';
    case Video = 'VIDEO';
    case CarouselAlbum = 'CAROUSEL_ALBUM';
    case Text = 'TEXT';
}
