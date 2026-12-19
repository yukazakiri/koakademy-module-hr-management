<?php

declare(strict_types=1);

namespace Modules\HrManagement\Contracts;

interface HrStudentResolver
{
    public function resolve(mixed $student): ?object;
}
