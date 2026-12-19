<?php

declare(strict_types=1);

namespace Modules\HrManagement\Enums;

enum HrLeaveDayType: string
{
    case FullDay = 'full_day';
    case HalfDay = 'half_day';
    case Morning = 'morning';
    case Afternoon = 'afternoon';
}
