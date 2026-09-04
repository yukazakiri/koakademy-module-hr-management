<?php

declare(strict_types=1);

namespace Modules\HrManagement\Contracts;

interface HrTenantResolver
{
    public function currentTenantId(): int|string|null;
}
