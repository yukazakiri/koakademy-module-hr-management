<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\HrManagement\Providers\HrManagementServiceProvider;

it('registers provider, default config, navigation, and admin routes', function (): void {
    expect(config('hr-management.module'))->toBe('HrManagement');
    expect(config('hr-management.alias'))->toBe('hr-management');
    expect(config('hr-management.admin_prefix'))->toBe('administrators/hr-management');

    $navigation = require dirname(__DIR__, 2).'/config/navigation.php';
    expect($navigation['admin'][0]['id'])->toBe('admin-hr-management');
    expect($navigation['admin'][0]['title'])->toBe('HR Management');
    expect($navigation['admin'][0]['link'])->toBe('/administrators/hr-management');
    expect($navigation['admin'][0]['inertiaPage'])->toBe('HrManagement/Index');
    expect($navigation['admin'][0]['requiredPermission'])->toContain('hr.people.view');

    expect(Route::has('administrators.hr-management.index'))->toBeTrue();
    expect(route('administrators.hr-management.index'))->toContain('/administrators/hr-management');
});

it('has no public HR routes registered', function (): void {
    $routes = Route::getRoutes();
    $publicHrRoutes = [];

    foreach ($routes as $route) {
        $uri = $route->uri();
        if (str_starts_with($uri, 'hr/') || str_starts_with($uri, 'public/hr')) {
            $publicHrRoutes[] = $uri;
        }
    }

    expect($publicHrRoutes)->toBe([]);
});
