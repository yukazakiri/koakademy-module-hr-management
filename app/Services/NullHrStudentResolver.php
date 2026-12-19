<?php

declare(strict_types=1);

namespace Modules\HrManagement\Services;

use Modules\HrManagement\Contracts\HrStudentResolver;

final class NullHrStudentResolver implements HrStudentResolver
{
    public function resolve(mixed $student): ?object
    {
        return is_object($student) ? $student : null;
    }
}
