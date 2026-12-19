<?php

declare(strict_types=1);

namespace Modules\HrManagement\Tests;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\HrManagement\Providers\HrManagementServiceProvider;
use Orchestra\Testbench\TestCase as OrchestraTestCase;

class TestHrUser extends Authenticatable
{
    protected $guarded = [];

    public function hasAnyPermission(array $permissions): bool
    {
        return array_intersect($permissions, (array) ($this->permissions ?? [])) !== [];
    }

    public function can($abilities, $arguments = []): bool
    {
        return in_array($abilities, (array) ($this->permissions ?? []), true);
    }
}

abstract class TestCase extends OrchestraTestCase
{
    use RefreshDatabase;

    protected function getPackageProviders($app): array
    {
        return [HrManagementServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        $app['config']->set('hr-management.version', '1.0.0');
    }

    protected function makeUser(string $email, string $role = 'user', array $permissions = [], bool $isSuperAdmin = false, string|int|null $supervisorPersonId = null, ?int $id = null): TestHrUser
    {
        return new TestHrUser([
            'id' => $id ?? 999,
            'email' => $email,
            'role' => $role,
            'permissions' => $permissions,
            'is_super_admin' => $isSuperAdmin,
            'supervisor_hr_person_id' => $supervisorPersonId,
        ]);
    }
}
