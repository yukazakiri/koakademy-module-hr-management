<?php

declare(strict_types=1);

use Modules\HrManagement\Providers\HrManagementServiceProvider;

it('exposes hr management package metadata and boots the provider', function (): void {
    $packageRoot = dirname(__DIR__, 2);

    $composer = json_decode(file_get_contents($packageRoot.'/composer.json'), true, 512, JSON_THROW_ON_ERROR);
    $module = json_decode(file_get_contents($packageRoot.'/module.json'), true, 512, JSON_THROW_ON_ERROR);

    expect($composer['name'])->toBe('koakademy/hr-management');
    expect($composer['require']['filament/filament'])->toBe('^5.0');
    expect($composer['require']['inertiajs/inertia-laravel'])->toBe('^3.0');
    expect($composer['autoload']['psr-4']['Modules\\HrManagement\\'])->toBe('app/');
    expect($composer['autoload']['psr-4']['Modules\\HrManagement\\Database\\Factories\\'])->toBe('database/factories/');
    expect($composer['autoload']['psr-4']['Modules\\HrManagement\\Database\\Seeders\\'])->toBe('database/seeders/');
    expect($composer['autoload-dev']['psr-4']['Modules\\HrManagement\\Tests\\'])->toBe('tests/');
    expect($composer['require']['spatie/laravel-permission'])->toBe('^6.21');

    expect($module['name'])->toBe('HrManagement');
    expect($module['alias'])->toBe('hr-management');
    expect($module['composer_package'])->toBe('koakademy/hr-management');
    expect($module['version'])->toBe('1.0.0');
    expect($module['compatibility']['filament'])->toBe('^5.0');
    expect($module['compatibility']['laravel'])->toBe('^13.0');
    expect($module['providers'])->toContain(HrManagementServiceProvider::class);

    expect(config('hr-management.module'))->toBe('HrManagement');
    expect(config('hr-management.alias'))->toBe('hr-management');
    expect(config('hr-management.version'))->toBe('1.0.0');
});
