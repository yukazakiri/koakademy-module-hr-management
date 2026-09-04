<?php

declare(strict_types=1);

namespace Modules\HrManagement\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\HrManagement\Contracts\HrStudentResolver;
use Modules\HrManagement\Contracts\HrTenantResolver;
use Modules\HrManagement\Contracts\HrUserResolver;
use Modules\HrManagement\Services\NullHrStudentResolver;
use Modules\HrManagement\Services\NullHrTenantResolver;
use Modules\HrManagement\Services\NullHrUserResolver;

final class HrManagementServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
        $this->app->singleton(HrUserResolver::class, NullHrUserResolver::class);
        $this->app->singleton(HrStudentResolver::class, NullHrStudentResolver::class);
        $this->app->singleton(HrTenantResolver::class, NullHrTenantResolver::class);
    }

    public function boot(): void
    {
        $basePath = dirname(__DIR__, 2);

        $this->loadMigrationsFrom($basePath.'/database/migrations');
        $this->loadViewsFrom($basePath.'/resources/views', 'hr-management');
        $this->mergeConfigFrom($basePath.'/config/hr-management.php', 'hr-management');
    }
}
