<?php

declare(strict_types=1);

namespace Modules\HrManagement\Enums;

enum HrLeaveRequestStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';
}
