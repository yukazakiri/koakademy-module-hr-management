<?php

declare(strict_types=1);

namespace Modules\HrManagement\Enums;

enum HrCorrectionStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
}
