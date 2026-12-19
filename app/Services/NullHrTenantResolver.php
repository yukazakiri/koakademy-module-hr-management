<?php

declare(strict_types=1);

namespace Modules\HrManagement\Services;

use Modules\HrManagement\Contracts\HrTenantResolver;

final class NullHrTenantResolver implements HrTenantResolver
{
    public function currentTenantId(): int|string|null
    {
        return null;
    }
}
