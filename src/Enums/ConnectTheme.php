<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

/**
 * The connect page theme; Auto clears a forced theme so the page follows the visitor again.
 */
enum ConnectTheme: string
{
    case Light = 'light';
    case Dark = 'dark';
    case Auto = 'auto';
}
