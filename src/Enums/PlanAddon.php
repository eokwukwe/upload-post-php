<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

/**
 * The extra profiles add-on of a plan step.
 */
enum PlanAddon: string
{
    case Small = 'small';
    case Big = 'big';
}
