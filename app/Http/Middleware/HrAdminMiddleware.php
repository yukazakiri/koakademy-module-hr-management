<?php

declare(strict_types=1);

namespace Modules\HrManagement\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\HrManagement\Services\HrManagementAuthorization;
use Symfony\Component\HttpFoundation\Response;

final class HrAdminMiddleware
{
    public function __construct(private readonly HrManagementAuthorization $authorization) {}

    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($this->authorization->canAccessDashboard($request->user()), 403);

        return $next($request);
    }
}
