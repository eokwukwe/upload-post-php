<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

/** Actions on a published X post through posts/action. */
enum PostAction: string
{
    case Bookmark = 'bookmark';
    case Unbookmark = 'unbookmark';
    case Unrepost = 'unrepost';
}
