<?php

declare(strict_types=1);

namespace Modules\HrManagement\Enums;

enum HrPersonStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Completed = 'completed';
}
