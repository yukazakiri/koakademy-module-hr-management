<?php

declare(strict_types=1);

namespace Modules\HrManagement\Enums;

enum HrPersonType: string
{
    case Employee = 'employee';
    case InternalOjt = 'internal_ojt';
    case ExternalOjt = 'external_ojt';
}
