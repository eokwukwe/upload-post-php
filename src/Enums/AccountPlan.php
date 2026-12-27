<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

/**
 * The plan steps auto-upgrade moves between, capitalised as the API sends them.
 */
enum AutoUpgradePlan: string
{
    case Basic = 'Basic';
    case Professional = 'Professional';
    case Advanced = 'Advanced';
    case Business = 'Business';
}
