<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum WebhookDeliveryTarget: string
{
    case Account = 'account';
    case Profile = 'profile';
    case Subscription = 'subscription';
}
