<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum CommentAction: string
{
    case Hide = 'hide';
    case Unhide = 'unhide';
    case Like = 'like';
    case Unlike = 'unlike';
    case Pin = 'pin';
    case Unpin = 'unpin';
    case Edit = 'edit';
    case EnableComments = 'enable_comments';
    case DisableComments = 'disable_comments';
    case Hold = 'hold';
    case Approve = 'approve';
    case Ignore = 'ignore';
}
