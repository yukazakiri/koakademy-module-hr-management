<?php

declare(strict_types=1);

namespace Modules\HrManagement\Enums;

enum HrEvaluationStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case Reviewed = 'reviewed';
    case Finalized = 'finalized';
}
