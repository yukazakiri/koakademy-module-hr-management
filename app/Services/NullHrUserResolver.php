<?php

declare(strict_types=1);

namespace Modules\HrManagement\Services;

use Modules\HrManagement\Contracts\HrUserResolver;

final class NullHrUserResolver implements HrUserResolver
{
    public function resolve(mixed $person): ?object
    {
        return is_object($person) ? $person : null;
    }
}
