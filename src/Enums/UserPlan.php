<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

/**
 * The account plan as listUsers() reports it, in lowercase; `default` is the Free plan.
 */
enum UserPlan: string
{
    case Default = 'default';
    case Basic = 'basic';
    case Professional = 'professional';
    case Advanced = 'advanced';
    case Business = 'business';
}
