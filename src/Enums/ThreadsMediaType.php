<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum ThreadsMediaType: string
{
    case TextPost = 'TEXT_POST';
    case Image = 'IMAGE';
    case Video = 'VIDEO';
    case CarouselAlbum = 'CAROUSEL_ALBUM';
    case Audio = 'AUDIO';
    case RepostFacade = 'REPOST_FACADE';
}
