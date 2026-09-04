<?php

declare(strict_types=1);

namespace Modules\HrManagement\Enums;

enum HrAttendanceStatus: string
{
    case Present = 'present';
    case Absent = 'absent';
    case Late = 'late';
    case Excused = 'excused';
}
