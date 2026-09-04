<?php

declare(strict_types=1);

namespace Modules\HrManagement\Contracts;

interface HrUserResolver
{
    public function resolve(mixed $person): ?object;
}
