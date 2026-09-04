<?php

declare(strict_types=1);

namespace Modules\HrManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\HrManagement\Services\HrManagementAuthorization;

final class HrManagementPermissionSeeder extends Seeder
{
    public function run(): void
    {
        if (! class_exists(\Spatie\Permission\Models\Permission::class)) {
            return;
        }

        foreach (HrManagementAuthorization::PERMISSIONS as $permission) {
            \Spatie\Permission\Models\Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        if (! class_exists(\Spatie\Permission\Models\Role::class)) {
            return;
        }

        $role = \Spatie\Permission\Models\Role::where('name', 'hr_manager')
            ->where('guard_name', 'web')
            ->first();

        if ($role !== null) {
            $role->givePermissionTo(HrManagementAuthorization::PERMISSIONS);
        }
    }
}
