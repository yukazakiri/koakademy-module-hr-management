<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Modules\HrManagement\Contracts\HrStudentResolver;
use Modules\HrManagement\Contracts\HrTenantResolver;
use Modules\HrManagement\Contracts\HrUserResolver;
use Modules\HrManagement\Http\Middleware\HrAdminMiddleware;
use Modules\HrManagement\Services\HrManagementAuthorization;
use Modules\HrManagement\Services\NullHrStudentResolver;
use Modules\HrManagement\Services\NullHrTenantResolver;
use Modules\HrManagement\Services\NullHrUserResolver;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

function hrAuthorizationUser(string $email, string $role = 'user', array $permissions = [], bool $isSuperAdmin = false, ?int $supervisorPersonId = null, ?int $id = null): object
{
    return new class($email, $role, $permissions, $isSuperAdmin, $supervisorPersonId, $id)
    {
        public function __construct(
            public string $email,
            public string $role,
            public array $permissions,
            public bool $is_super_admin,
            public ?int $supervisor_hr_person_id,
            public ?int $id,
        ) {}

        public function hasAnyPermission(array $permissions): bool
        {
            return array_intersect($permissions, $this->permissions) !== [];
        }

        public function can(string $permission): bool
        {
            return in_array($permission, $this->permissions, true);
        }
    };
}

function hrAuthorizationPerson(int $id, ?int $userId = null, ?int $supervisorPersonId = null): object
{
    return (object) [
        'id' => $id,
        'user_id' => $userId,
        'supervisor_hr_person_id' => $supervisorPersonId,
    ];
}

it('HrAuthorization exposes the required HR permission matrix', function (): void {
    expect(app(HrManagementAuthorization::class)->permissions())->toBe([
        'hr.dashboard.view',
        'hr.people.view',
        'hr.people.create',
        'hr.people.update',
        'hr.people.delete',
        'hr.attendance.view',
        'hr.attendance.manage',
        'hr.attendance.approve',
        'hr.leave.view',
        'hr.leave.manage',
        'hr.leave.approve',
        'hr.leave.override',
        'hr.evaluations.view',
        'hr.evaluations.templates.manage',
        'hr.evaluations.submit',
        'hr.evaluations.finalize',
        'hr.settings.manage',
    ]);
});

it('HrAuthorization lets HR managers and system users manage HR records', function (): void {
    $authorization = app(HrManagementAuthorization::class);
    $hrManager = hrAuthorizationUser('hr.manager@example.com', 'hr_manager');
    $developer = hrAuthorizationUser('developer@example.com', 'developer');
    $admin = hrAuthorizationUser('admin@example.com', 'admin');
    $superAdmin = hrAuthorizationUser('super@example.com', 'user', isSuperAdmin: true);

    foreach ([$hrManager, $developer, $admin, $superAdmin] as $user) {
        foreach ($authorization->permissions() as $permission) {
            expect($authorization->allows($user, $permission))->toBeTrue();
        }
    }
});

it('HrAuthorization supports explicit permissions without broad role grants', function (): void {
    $authorization = app(HrManagementAuthorization::class);
    $financeUser = hrAuthorizationUser('finance@example.com', 'accounting_officer');
    $studentServiceUser = hrAuthorizationUser('student-service@example.com', 'registrar');
    $facultyUser = hrAuthorizationUser('faculty@example.com', 'instructor');
    $supportUser = hrAuthorizationUser('support@example.com', 'it_support');
    $permittedUser = hrAuthorizationUser('regular@example.com', 'user', ['hr.people.update']);

    foreach ([$financeUser, $studentServiceUser, $facultyUser, $supportUser] as $user) {
        expect($authorization->canAccessDashboard($user))->toBeFalse()
            ->and($authorization->allows($user, 'hr.people.update'))->toBeFalse();
    }

    expect($authorization->allows($permittedUser, 'hr.people.update'))->toBeTrue()
        ->and($authorization->allows($permittedUser, 'hr.people.delete'))->toBeFalse();
});

it('HrAuthorization scopes supervisor access to assigned people only', function (): void {
    $authorization = app(HrManagementAuthorization::class);
    $supervisor = hrAuthorizationUser('supervisor@example.com', supervisorPersonId: 200);
    $assignedPerson = hrAuthorizationPerson(id: 301, userId: 21, supervisorPersonId: 200);
    $unassignedPerson = hrAuthorizationPerson(id: 302, userId: 22, supervisorPersonId: 201);
    $noLoginPerson = hrAuthorizationPerson(id: 303, supervisorPersonId: 200);

    expect($authorization->allows($supervisor, 'hr.people.view', $assignedPerson))->toBeTrue()
        ->and($authorization->allows($supervisor, 'hr.leave.approve', $assignedPerson))->toBeTrue()
        ->and($authorization->allows($supervisor, 'hr.attendance.approve', $noLoginPerson))->toBeTrue()
        ->and($authorization->allows($supervisor, 'hr.people.view', $unassignedPerson))->toBeFalse()
        ->and($authorization->allows($supervisor, 'hr.people.update', $assignedPerson))->toBeFalse()
        ->and($authorization->allows($supervisor, 'hr.settings.manage', $assignedPerson))->toBeFalse();
});

it('HrAuthorization limits employee and OJT self access to explicit self-aware routes', function (): void {
    $authorization = app(HrManagementAuthorization::class);
    $employee = hrAuthorizationUser('employee@example.com', id: 77);
    $student = hrAuthorizationUser('student@example.com', 'student', id: 88);
    $employeePerson = hrAuthorizationPerson(id: 501, userId: 77);
    $studentPerson = hrAuthorizationPerson(id: 502, userId: 88);
    $otherPerson = hrAuthorizationPerson(id: 503, userId: 99);
    $noLoginPerson = hrAuthorizationPerson(id: 504);

    expect($authorization->allows($employee, 'hr.people.view', $employeePerson))->toBeFalse()
        ->and($authorization->allows($employee, 'hr.people.view', $employeePerson, supportsSelfAccess: true))->toBeTrue()
        ->and($authorization->allows($student, 'hr.evaluations.submit', $studentPerson, supportsSelfAccess: true))->toBeTrue()
        ->and($authorization->allows($employee, 'hr.people.delete', $employeePerson, supportsSelfAccess: true))->toBeFalse()
        ->and($authorization->allows($employee, 'hr.people.view', $otherPerson, supportsSelfAccess: true))->toBeFalse()
        ->and($authorization->allows($employee, 'hr.people.view', $noLoginPerson, supportsSelfAccess: true))->toBeFalse();
});

it('HrAuthorization middleware denies unrelated users and allows dashboard viewers', function (): void {
    $middleware = app(HrAdminMiddleware::class);
    $request = Request::create('/administrators/hr', 'GET');
    $request->setUserResolver(fn (): object => hrAuthorizationUser('regular@example.com'));

    expect(fn () => $middleware->handle($request, fn (): Response => new Response('ok')))
        ->toThrow(HttpException::class);

    $request->setUserResolver(fn (): object => hrAuthorizationUser('hr.manager@example.com', 'hr_manager'));

    expect($middleware->handle($request, fn (): Response => new Response('ok'))->getStatusCode())->toBe(200);
});

it('HrAuthorization binds standalone null host adapters under Testbench', function (): void {
    expect(app(HrUserResolver::class))->toBeInstanceOf(NullHrUserResolver::class)
        ->and(app(HrStudentResolver::class))->toBeInstanceOf(NullHrStudentResolver::class)
        ->and(app(HrTenantResolver::class))->toBeInstanceOf(NullHrTenantResolver::class);
});
