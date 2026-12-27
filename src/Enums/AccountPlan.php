<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

/**
 * The account plan, capitalised as getCurrentUser() and auto-upgrade send it.
 * Auto-upgrade steps never report Default (the Free plan).
 */
enum AccountPlan: string
{
    case Default = 'Default';
    case Basic = 'Basic';
    case Professional = 'Professional';
    case Advanced = 'Advanced';
    case Business = 'Business';
}
