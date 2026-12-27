<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum AutoUpgradeIneligibleReason: string
{
    case FreePlan = 'free_plan';
    case NoActiveSubscription = 'no_active_subscription';
    case TopPlan = 'top_plan';
}
